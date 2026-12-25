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
    // ===== បញ្ជីការទិញចូល =====
    public function index(Request $request)
    {
        $query = Purchase::with(['supplier', 'stockKeeper.user'])->latest('purchase_date');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('reference_no', 'like', "%{$s}%")
                ->orWhereHas('supplier', fn($sq) => $sq->where('name', 'like', "%{$s}%")));
        }

        $purchases = $query->get()->map(fn($p) => [
            'id'           => $p->id,
            'reference_no' => $p->reference_no,
            'supplier'     => $p->supplier->name ?? '-',
            'keeper'       => $p->stockKeeper->user->name ?? '-',
            'date'         => $p->purchase_date->format('d/m/Y'),
            'total'        => $p->total,
            'paid'         => $p->paid,
            'debt'         => $p->debt,
            'status'       => $p->status,
            'due_date'     => $p->due_date?->format('d/m/Y'),
        ]);

        return view('purchases', [
            'purchases'  => $purchases,
            'searchTerm' => $request->search ?? '',
            'stats'      => [
                'count'     => Purchase::count(),
                'total'     => Purchase::sum('total'),
                'debt'      => Purchase::sum('debt'),
                'thisMonth' => Purchase::whereMonth('purchase_date', now()->month)
                                ->whereYear('purchase_date', now()->year)->sum('total'),
            ],
        ]);
    }

    // ===== Form ទិញចូល =====
    public function create()
    {
        return view('purchase_form', [
            'suppliers' => Supplier::orderBy('name')->get(['id', 'name']),
            'products'  => Product::where('is_active', true)->orderBy('name')
                            ->get(['id', 'code', 'name', 'unit', 'cost_price']),
            'nextRef'   => 'PUR-' . str_pad((Purchase::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
        ]);
    }

    // ===== រក្សាទុកការទិញ + ស្តុកចូល + បំណុល =====
    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id'        => ['required', 'exists:suppliers,id'],
            'purchase_date'      => ['nullable', 'date'],
            'due_date'           => ['nullable', 'date'],
            'paid_amount'        => ['required', 'numeric', 'min:0'],
            'payment_method'     => ['nullable', 'in:cash,transfer,check'],
            'note'               => ['nullable', 'string'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty'        => ['required', 'integer', 'min:1'],
            'items.*.cost_price' => ['required', 'numeric', 'min:0'],
        ]);

        $total = round(collect($data['items'])->sum(fn($i) => $i['qty'] * $i['cost_price']), 2);
        $paid  = round((float) $data['paid_amount'], 2);

        if ($paid > $total) {
            return back()->withInput()->withErrors([
                'paid_amount' => 'ចំនួនបានបង់ មិនអាចលើសទឹកប្រាក់សរុប ($' . number_format($total, 2) . ') បានទេ។',
            ]);
        }

        $purchase = DB::transaction(function () use ($data, $total, $paid) {
            $user = auth()->user();

            // Admin អាចគ្មាន profile ក្នុង stock_keepers → បង្កើតស្វ័យប្រវត្តិ
            $keeper = $user->stockKeeper ?: StockKeeper::create([
                'user_id'        => $user->id,
                'keeper_code'    => 'KEEP-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),
                'warehouse_zone' => 'Main',
            ]);

            $debt    = round($total - $paid, 2);
            $status  = $debt <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'pending');
            $ref     = 'PUR-' . str_pad((Purchase::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT);
            $dueDate = $debt > 0 ? ($data['due_date'] ?? now()->addDays(30)->toDateString()) : null;

            // 1. Purchase (header)
            $purchase = Purchase::create([
                'reference_no'    => $ref,
                'supplier_id'     => $data['supplier_id'],
                'stock_keeper_id' => $keeper->id,
                'total'           => $total,
                'paid'            => $paid,
                'debt'            => $debt,
                'due_date'        => $dueDate,
                'status'          => $status,
                'purchase_date'   => $data['purchase_date'] ?? now(),
                'note'            => $data['note'] ?? null,
            ]);

            // 2. Purchase items + ស្តុកចូល + កត់ត្រា stock_movements
            foreach ($data['items'] as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id'  => $item['product_id'],
                    'qty'         => $item['qty'],
                    'cost_price'  => $item['cost_price'],
                    'subtotal'    => $item['qty'] * $item['cost_price'],
                ]);

                $product = Product::lockForUpdate()->find($item['product_id']);
                $before  = $product->stock_qty;

                $product->receiveNewStock((float) $item['qty']);
                $product->cost_price = $item['cost_price'];   // តម្លៃដើមចុងក្រោយ
                $product->save();

                StockMovement::create([
                    'product_id'   => $product->id,
                    'user_id'      => $user->id,
                    'type'         => 'restock',
                    'qty'          => $item['qty'],
                    'stock_before' => $before,
                    'stock_after'  => $product->stock_qty,
                    'cost_price'   => $item['cost_price'],
                    'note'         => 'Purchase ' . $ref,
                ]);
            }

            // 3. Supplier: សរុបទិញ, បំណុល, ថ្ងៃបង់
            $supplier = Supplier::find($data['supplier_id']);
            $supplier->increment('total_purchased', $total);
            if ($debt > 0) {
                $supplier->increment('balance', $debt);
            }
            if ($paid > 0) {
                $supplier->last_payment_date = now();
                $supplier->save();
            }

            // 4. បើនៅជំពាក់ → debts (payable) + payment ដំបូង (direction = out)
            if ($debt > 0) {
                $debtRow = Debt::create([
                    'debt_code'        => 'DEBT-' . str_pad((Debt::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
                    'debtor_type'      => Supplier::class,
                    'debtor_id'        => $supplier->id,
                    'purchase_id'      => $purchase->id,
                    'direction'        => 'payable',        // យើងជំពាក់គេ
                    'original_amount'  => $debt,
                    'paid_amount'      => 0,
                    'remaining_amount' => $debt,
                    'due_date'         => $dueDate,
                    'status'           => 'active',
                ]);

                if ($paid > 0) {
                    Payment::create([
                        'debt_id'        => $debtRow->id,
                        'user_id'        => $user->id,
                        'reference_no'   => 'PAY-' . str_pad((Payment::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
                        'amount'         => $paid,
                        'direction'      => 'out',
                        'payment_method' => $data['payment_method'] ?? 'cash',
                        'payment_date'   => now(),
                        'note'           => 'Initial payment ' . $ref,
                    ]);
                }
            }

            return $purchase;
        });

        return redirect()->route('purchases.show', $purchase)
            ->with('status', 'ការទិញចូលត្រូវបានរក្សាទុក ស្តុកត្រូវបានបូកចូលរួចរាល់។');
    }

    // ===== លម្អិតការទិញ =====
    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.product', 'stockKeeper.user']);

        $debt     = Debt::where('purchase_id', $purchase->id)->first();
        $payments = $debt
            ? Payment::where('debt_id', $debt->id)->orderBy('payment_date')->get()
            : collect();

        return view('purchase_show', compact('purchase', 'debt', 'payments'));
    }

    // ===== សងអ្នកផ្គត់ផ្គង់ (បំណុលនៅសល់) =====
    public function repay(Request $request, Purchase $purchase)
    {
        $debt = Debt::where('purchase_id', $purchase->id)->first();

        if (!$debt || $debt->remaining_amount <= 0) {
            return back()->with('error', 'ការទិញនេះគ្មានបំណុលនៅសល់ទេ។');
        }

        $data = $request->validate([
            'amount'         => ['required', 'numeric', 'min:0.01', 'max:' . $debt->remaining_amount],
            'payment_method' => ['nullable', 'in:cash,transfer,check'],
        ]);
        $amount = round((float) $data['amount'], 2);

        DB::transaction(function () use ($purchase, $debt, $amount, $data) {
            // purchases
            $purchase->paid   = $purchase->paid + $amount;
            $purchase->debt   = max(0, round($purchase->debt - $amount, 2));
            $purchase->status = $purchase->debt <= 0 ? 'paid' : 'partial';
            $purchase->save();

            // debts
            $remaining = max(0, round($debt->remaining_amount - $amount, 2));
            $debt->paid_amount      = $debt->paid_amount + $amount;
            $debt->remaining_amount = $remaining;
            $debt->status           = $remaining <= 0 ? 'paid' : 'partial';
            $debt->save();

            // payments
            Payment::create([
                'debt_id'        => $debt->id,
                'user_id'        => auth()->id(),
                'reference_no'   => 'PAY-' . str_pad((Payment::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
                'amount'         => $amount,
                'direction'      => 'out',
                'payment_method' => $data['payment_method'] ?? 'cash',
                'payment_date'   => now(),
                'note'           => 'Repay ' . $purchase->reference_no,
            ]);

            // supplier balance ថយចុះ
            $supplier = $purchase->supplier;
            $supplier->decrement('balance', $amount);
            $supplier->last_payment_date = now();
            $supplier->save();
        });

        return back()->with('status', 'បានសងអ្នកផ្គត់ផ្គង់ $' . number_format($amount, 2));
    }
}