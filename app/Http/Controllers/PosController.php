<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Tax;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->where('is_active', true)->get()->map(fn($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'desc' => $p->category->name ?? '',
            'category_id' => $p->category_id,
            'price' => $p->sell_price,
            'stock' => $p->stock_qty,
            'alert' => $p->stock_alert,
            'image' => $p->image,
            'stock_label' => 'OLD ' . rtrim(rtrim(number_format($p->stock_old_qty, 2), '0'), '.')
                . ' · NEW ' . rtrim(rtrim(number_format($p->stock_new_qty, 2), '0'), '.'),
        ]);

        $categories = Category::orderBy('name')->get(['id', 'name']);

        $frozenCustomerIds = Sale::where('credit', '>', 0)
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->startOfDay())
            ->distinct()->pluck('customer_id');

        $customers = Customer::with('customerType')
            ->where('name', '!=', 'Walk-in Customer')
            ->get()->map(fn($c) => [
            'id' => $c->id,
            'name' => $c->name,
            'type' => $c->customerType->name ?? 'Retail',
            'discount' => $c->customerType->discount_pct ?? 0,
            'frozen' => $frozenCustomerIds->contains($c->id),
        ]);

        $tax = Tax::where('is_active', true)->first();

        return view('pos', [
            'products' => $products,
            'categories' => $categories,
            'customers' => $customers,
            'taxRate' => $tax->rate ?? 0,
            'nextInvoice' => str_pad(Sale::max('id') + 1, 4, '0', STR_PAD_LEFT),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'discount_pct' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'due_date' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'in:cash,bank'],
        ]);

        // Every sale must be attributed to a real customer — no anonymous Walk-in sales.
        $selectedCustomer = Customer::find($data['customer_id']);
        if (!$selectedCustomer || $selectedCustomer->name === 'Walk-in Customer') {
            return response()->json([
                'message' => 'ការលក់ត្រូវភ្ជាប់ជាមួយអតិថិជនពិតប្រាកដ។ សូមជ្រើសរើស ឬបង្កើតអតិថិជនថ្មី។',
            ], 422);
        }

        // ========================================
        // ⭐ ការត្រួតពិនិត្យ — Frozen (ហួសកំណត់សង)
        // ========================================
        $overdueSale = Sale::where('customer_id', $selectedCustomer->id)
            ->where('credit', '>', 0)
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->startOfDay())
            ->orderBy('due_date')
            ->first();

        if ($overdueSale) {
            return response()->json([
                'message' => "អតិថិជន \"{$selectedCustomer->name}\" ត្រូវបានទប់ស្កាត់ មិនអាចទិញបន្ថែមបានទេ!\n"
                    . "វិក្កយបត្រ {$overdueSale->invoice_no} ហួសកំណត់សងថ្ងៃទី " . $overdueSale->due_date->format('d/m/Y') . "\n"
                    . "ជំពាក់: \${$overdueSale->credit}\n"
                    . "សូមទូទាត់បំណុលនេះសិន មុននឹងទិញបន្ថែម។",
            ], 422);
        }

        // ========================================
        // ⭐ ការត្រួតពិនិត្យ ២ — Credit Limit
        // ========================================
        $tax = Tax::where('is_active', true)->first();
        $taxRate = $tax->rate ?? 0;
        $subtotal = collect($data['items'])->sum(fn($i) => $i['qty'] * $i['price']);
        $discount = $subtotal * (($data['discount_pct'] ?? 0) / 100);
        $afterDiscount = $subtotal - $discount;
        $taxAmount = $afterDiscount * ($taxRate / 100);
        $total = $afterDiscount + $taxAmount;
        $paid = $data['paid_amount'];
        $credit = max(0, $total - $paid);

        if ($credit > 0) {
            $customer = $selectedCustomer;
            if ($customer && $customer->credit_limit > 0) {
                // បំណុលថ្មីសរុប = បំណុលចាស់ + credit ថ្មី
                $currentDebt = $customer->balance ?? 0;
                $newTotalDebt = $currentDebt + $credit;

                if ($newTotalDebt > $customer->credit_limit) {
                    $available = max(0, $customer->credit_limit - $currentDebt);
                    return response()->json([
                        'message' => "អតិថិជន \"{$customer->name}\" លើសដែនកំណត់ឥណទាន!\n"
                            . "ដែនកំណត់: \${$customer->credit_limit}\n"
                            . "បំណុលបច្ចុប្បន្ន: \${$currentDebt}\n"
                            . "អាចជំពាក់បន្ថែម: \${$available}\n"
                            . "សូមបង់ច្រើនជាងនេះ ឬកាត់បន្ថយទំនិញ។",
                    ], 422);
                }
            }
        }

        // ===== Save sale (ដូចមុន) =====
        $paymentMethodChosen = $data['payment_method'] ?? 'cash';
        $requestedByProduct = collect($data['items'])
            ->groupBy('product_id')
            ->map(fn($items) => $items->sum(fn($item) => (float) $item['qty']));

        $sale = DB::transaction(function () use ($data, $requestedByProduct, $tax, $taxRate, $subtotal, $discount, $total, $paid, $credit, $paymentMethodChosen) {
            $products = Product::whereIn('id', $requestedByProduct->keys())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($requestedByProduct as $productId => $requestedQty) {
                $product = $products->get($productId);
                if (!$product || $product->stock_qty <= 0) {
                    return response()->json([
                        'message' => 'ផលិតផលអស់ស្តុក ឬមិនមានទៀតហើយ — សូមផ្ទុកទំព័រឡើងវិញ។',
                    ], 422);
                }
                if ($product->stock_qty < $requestedQty) {
                    return response()->json([
                        'message' => "ផលិតផល \"{$product->name}\" មានស្តុកត្រឹម {$product->stock_qty} {$product->unit} ប៉ុណ្ណោះ!",
                    ], 422);
                }
            }

            $cashier = auth()->user()->cashier;
            if (!$cashier) {
                $cashier = \App\Models\Cashier::create([
                    'user_id' => auth()->id(),
                    'cashier_code' => 'CASH-' . str_pad(auth()->id(), 3, '0', STR_PAD_LEFT),
                    'commission_rate' => 0,
                ]);
            }

            $change = max(0, $paid - $total);
            $paymentMethod = $credit > 0 ? 'credit' : $paymentMethodChosen;
            $customerId = $data['customer_id'];

            $sale = Sale::create([
                'invoice_no' => 'INV-' . str_pad(Sale::max('id') + 1, 4, '0', STR_PAD_LEFT),
                'customer_id' => $customerId,
                'cashier_id' => $cashier->id,
                'tax_id' => $tax->id ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'paid' => min($paid, $total),
                'credit' => $credit,
                'change_amount' => $change,
                'due_date' => $credit > 0 ? ($data['due_date'] ?? now()->addDays(30)) : null,
                'payment_method' => $paymentMethod,
                'status' => 'completed',
                'sale_date' => now(),
            ]);

            foreach ($data['items'] as $item) {
                $product = $products->get($item['product_id']);
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'cost_price' => $product->cost_price,
                    'subtotal' => $item['qty'] * $item['price'],
                ]);
                $product->consumeStock((float) $item['qty']);
                $product->save();
            }

            $debt = null;
            if ($credit > 0) {
                $debt = \App\Models\Debt::create([
                    'debt_code' => 'DEBT-' . str_pad(\App\Models\Debt::max('id') + 1, 4, '0', STR_PAD_LEFT),
                    'debtor_type' => Customer::class,
                    'debtor_id' => $customerId,
                    'sale_id' => $sale->id,
                    'direction' => 'receivable',
                    'original_amount' => $credit,
                    'paid_amount' => 0,
                    'remaining_amount' => $credit,
                    'due_date' => $sale->due_date,
                    'status' => 'active',
                ]);
                $customer = Customer::find($customerId);
                if ($customer) {
                    $customer->increment('balance', $credit);
                }
            }

            if ($paid > 0) {
                \App\Models\Payment::create([
                    'debt_id' => $debt->id ?? null,
                    'user_id' => auth()->id(),
                    'reference_no' => 'PAY-' . str_pad(\App\Models\Payment::max('id') + 1, 4, '0', STR_PAD_LEFT),
                    'amount' => $paid,
                    'direction' => 'in',
                    'payment_method' => $paymentMethodChosen,
                    'payment_date' => now(),
                ]);
                if ($debt) {
                    $debt->update(['paid_amount' => $paid]);
                }
            }

            return $sale;
        });

        if ($sale instanceof JsonResponse) {
            return $sale;
        }

        return response()->json([
            'invoice_no' => $sale->invoice_no,
            'total' => $sale->total,
            'paid' => $sale->paid,
            'credit' => $sale->credit,
            'change' => $sale->change_amount,
            'print_url' => route('sales.print', $sale->id),
        ]);
    }

    // Print Sale Invoice

    public function print(Sale $sale)
    {
        $sale->load(['items.product', 'customer', 'cashier.user', 'tax', 'debt']);

        return view('sale_print', [
            'sale' => $sale,
            'isPaid' => $sale->credit <= 0,        // បង់ពេញ?
            'shopName' => 'DEPOT — Tout Phirum Construction Materials',
            'shopInfo' => 'Phnom Penh, Cambodia · Tel: 0XX-XXX-XXX',
        ]);
    }
}