<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockKeeper;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with(['supplier', 'stockKeeper.user']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('reference_no', 'like', "%{$s}%")
                    ->orWhereHas('supplier', fn($sq) => $sq->where('name', 'like', "%{$s}%"));
            });
        }

        $purchases = $query->latest('purchase_date')->get()->map(fn($p) => [
            'id' => $p->id,
            'reference_no' => $p->reference_no,
            'supplier' => $p->supplier->name ?? '-',
            'keeper' => $p->stockKeeper->user->name ?? '-',
            'date' => $p->purchase_date->format('d/m/Y'),
            'total' => $p->total,
            'paid' => $p->paid,
            'debt' => $p->debt,
            'due_date' => $p->due_date ? $p->due_date->format('d/m/Y') : null,
            'status' => $p->status,
        ]);

        $ordersThisMonth = Purchase::whereMonth('purchase_date', now()->month)
            ->whereYear('purchase_date', now()->year)->count();
        $lastMonth = now()->subMonthNoOverflow();
        $ordersLastMonth = Purchase::whereMonth('purchase_date', $lastMonth->month)
            ->whereYear('purchase_date', $lastMonth->year)->count();
        $ordersGrowthPercent = $ordersLastMonth > 0
            ? (($ordersThisMonth - $ordersLastMonth) / $ordersLastMonth) * 100
            : ($ordersThisMonth > 0 ? 100 : 0);

        return view('purchase', [
            'purchases' => $purchases,
            'searchTerm' => $request->search ?? '',
            'stats' => [
                'count' => Purchase::count(),
                'total' => Purchase::sum('total'),
                'thisMonth' => Purchase::whereMonth('purchase_date', now()->month)
                    ->whereYear('purchase_date', now()->year)->sum('total'),
                'debt' => Purchase::sum('debt'),
                'ordersThisMonth' => $ordersThisMonth,
                'ordersGrowthPercent' => $ordersGrowthPercent,
            ],
        ]);
    }

    public function create()
    {
        return view('purchase_form', [
            'suppliers' => Supplier::orderBy('name')->get(),
            'products' => Product::orderBy('name')->get(['id', 'name', 'code', 'cost_price']),
            'nextRef' => 'PO-' . str_pad(Purchase::max('id') + 1, 4, '0', STR_PAD_LEFT),
        ]);
    }

    public function store(Request $request)
    {
        $isStockKeeper = auth()->user()->isStockKeeper();

        $data = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01'],
            'items.*.cost_price' => [$isStockKeeper ? 'nullable' : 'required', 'numeric', 'min:0'],
            'paid_amount' => [$isStockKeeper ? 'nullable' : 'required', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'in:cash,bank'],
            'due_date' => ['nullable', 'date'],
        ]);

        if ($isStockKeeper) {
            // ស្តុកគ្រប់គ្រងអាចកម្មង់ទំនិញបានតែប៉ុណ្ណោះ — តម្លៃ/ការបង់ប្រាក់ត្រូវបានគ្រប់គ្រងដោយអ្នកគ្រប់គ្រង
            $data['paid_amount'] = 0;
            foreach ($data['items'] as &$item) {
                if (!isset($item['cost_price']) || $item['cost_price'] === '' || $item['cost_price'] === null) {
                    $item['cost_price'] = Product::find($item['product_id'])->cost_price ?? 0;
                }
            }
            unset($item);
        }

        $total = collect($data['items'])->sum(fn($i) => $i['qty'] * $i['cost_price']);
        $paid = min($data['paid_amount'], $total);
        $debtAmount = max(0, round($total - $paid, 2));

        $purchase = DB::transaction(function () use ($data, $total, $paid, $debtAmount) {
            $stockKeeper = auth()->user()->stockKeeper;
            if (!$stockKeeper) {
                $stockKeeper = StockKeeper::create([
                    'user_id' => auth()->id(),
                    'keeper_code' => 'KEEP-' . str_pad(auth()->id(), 3, '0', STR_PAD_LEFT),
                    'warehouse_zone' => 'Main',
                ]);
            }

            $purchase = Purchase::create([
                'reference_no' => 'PO-' . str_pad(Purchase::max('id') + 1, 4, '0', STR_PAD_LEFT),
                'supplier_id' => $data['supplier_id'],
                'stock_keeper_id' => $stockKeeper->id,
                'total' => $total,
                'paid' => $paid,
                'debt' => $debtAmount,
                'due_date' => $debtAmount > 0 ? ($data['due_date'] ?? now()->addDays(30)) : null,
                'status' => $debtAmount > 0 ? ($paid > 0 ? 'partial' : 'pending') : 'paid',
                'purchase_date' => $data['purchase_date'] ?? now(),
                'note' => $data['note'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'cost_price' => $item['cost_price'],
                    'subtotal' => $item['qty'] * $item['cost_price'],
                ]);

                $before = $product->stock_qty;
                $product->receiveNewStock((float) $item['qty']);
                $product->cost_price = $item['cost_price'];
                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'restock',
                    'qty' => $item['qty'],
                    'stock_before' => $before,
                    'stock_after' => $product->stock_qty,
                    'cost_price' => $item['cost_price'],
                    'note' => 'Purchase ' . $purchase->reference_no,
                ]);
            }

            $debt = null;
            if ($debtAmount > 0) {
                $debt = Debt::create([
                    'debt_code' => 'DEBT-' . str_pad(Debt::max('id') + 1, 4, '0', STR_PAD_LEFT),
                    'debtor_type' => Supplier::class,
                    'debtor_id' => $data['supplier_id'],
                    'purchase_id' => $purchase->id,
                    'direction' => 'payable',
                    'original_amount' => $debtAmount,
                    'paid_amount' => 0,
                    'remaining_amount' => $debtAmount,
                    'due_date' => $purchase->due_date,
                    'status' => 'active',
                ]);
            }

            $supplier = Supplier::find($data['supplier_id']);
            $supplier?->increment('balance', $debtAmount);
            $supplier?->increment('total_purchased', $total);

            if ($paid > 0) {
                Payment::create([
                    'debt_id' => $debt->id ?? null,
                    'user_id' => auth()->id(),
                    'reference_no' => 'PAY-' . str_pad(Payment::max('id') + 1, 4, '0', STR_PAD_LEFT),
                    'amount' => $paid,
                    'direction' => 'out',
                    'payment_method' => $data['payment_method'] ?? 'cash',
                    'payment_date' => now(),
                ]);
                $supplier?->update(['last_payment_date' => now()]);
            }

            return $purchase;
        });

        return redirect()->route('purchases.show', $purchase)->with('status', 'ការទិញចូលត្រូវបានរក្សាទុក។');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['items.product', 'supplier', 'stockKeeper.user']);

        $debt = Debt::where('purchase_id', $purchase->id)->first();
        $payments = $debt ? $debt->payments()->latest('payment_date')->get() : collect();

        return view('purchase_show', [
            'purchase' => $purchase,
            'debt' => $debt,
            'payments' => $payments,
        ]);
    }

    public function repay(Request $request, Purchase $purchase)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $debt = Debt::where('purchase_id', $purchase->id)->first();

        if (!$debt || $debt->remaining_amount <= 0) {
            return back()->with('error', 'គ្មានបំណុលនៅសល់ទេ។');
        }

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:' . $debt->remaining_amount],
            'payment_method' => ['nullable', 'in:cash,bank'],
        ]);

        DB::transaction(function () use ($data, $purchase, $debt) {
            $amount = $data['amount'];

            $purchase->decrement('debt', $amount);
            $purchase->increment('paid', $amount);
            if ($purchase->fresh()->debt <= 0) {
                $purchase->update(['status' => 'paid']);
            }

            $debt->increment('paid_amount', $amount);
            $debt->decrement('remaining_amount', $amount);
            $debt->update(['status' => $debt->fresh()->remaining_amount <= 0 ? 'paid' : 'partial']);

            Payment::create([
                'debt_id' => $debt->id,
                'user_id' => auth()->id(),
                'reference_no' => 'PAY-' . str_pad(Payment::max('id') + 1, 4, '0', STR_PAD_LEFT),
                'amount' => $amount,
                'direction' => 'out',
                'payment_method' => $data['payment_method'] ?? 'cash',
                'payment_date' => now(),
            ]);

            $supplier = $purchase->supplier;
            $supplier?->decrement('balance', $amount);
            $supplier?->update(['last_payment_date' => now()]);
        });

        return back()->with('status', 'បានទទួលការសង $' . number_format($data['amount'], 2));
    }
}
