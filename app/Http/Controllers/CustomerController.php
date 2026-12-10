<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerType;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('phone', 'like', "%{$s}%"));
        }

        $allCustomers = $query->get()->map(function ($c) {
            $totalPurchases = \App\Models\Sale::where('customer_id', $c->id)->sum('total');
            $totalDebt = \App\Models\Sale::where('customer_id', $c->id)->sum('credit');

            // រកថ្ងៃសងជិតបំផុត (ក្នុង invoices ដែលនៅជំពាក់)
            $nearestDue = \App\Models\Sale::where('customer_id', $c->id)
                ->where('credit', '>', 0)
                ->whereNotNull('due_date')
                ->orderBy('due_date')
                ->value('due_date');

            $daysUntilDue = null;
            $isUrgent = false;
            $isOverdue = false;
            if ($nearestDue) {
                $daysUntilDue = now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($nearestDue)->startOfDay(), false);
                $isUrgent = $daysUntilDue >= 0 && $daysUntilDue <= 7;   // ជិតដល់ក្នុង ៧ ថ្ងៃ
                $isOverdue = $daysUntilDue < 0;                        // ហួសកំណត់សង → frozen
            }

            return [
                'id' => $c->id,
                'name' => $c->name,
                'initials' => strtoupper(substr($c->name, 0, 2)),
                'type' => $c->customerType->name ?? 'Retail',
                'email' => $c->email ?? '-',
                'phone' => $c->phone ?? '-',
                'total_purchased' => $totalPurchases,
                'total_debt' => $totalDebt,
                'has_debt' => $totalDebt > 0,
                'nearest_due' => $nearestDue ? \Carbon\Carbon::parse($nearestDue)->format('d/m/Y') : null,
                'days_until_due' => $daysUntilDue,
                'is_urgent' => $isUrgent,
                'is_overdue' => $isOverdue,
            ];
        });

        // ===== Sort: overdue (frozen) → urgent (ជិតថ្ងៃសង) → others =====
        $sorted = $allCustomers->sortBy(function ($c) {
            if ($c['is_overdue'])
                return -10000 + $c['days_until_due'];
            if ($c['is_urgent'])
                return $c['days_until_due'];
            return 9999;
        })->values();

        return view('customers', [
            'customers' => $sorted,
            'searchTerm' => $request->search ?? '',
            'total' => $sorted->count(),
            'stats' => [
                'total' => Customer::count(),
                'active' => Customer::where('debt_status', 'good')->count(),
                'outstanding' => \App\Models\Sale::whereHas('customer')->sum('credit'),
                'newThisMonth' => Customer::whereMonth('created_at', now()->month)->count(),
            ],
        ]);
    }

    public function create()
{
    return view('customer_form', [
        'customer' => null,
        'types'    => \App\Models\CustomerType::orderBy('name')->get(),  // ← ត្រូវប្រាកដមាន
    ]);
}

    public function store(Request $request)
    {
        $data = $this->validateCustomer($request);
        Customer::create($data);
        return redirect()->route('customers.index')->with('status', 'អតិថិជនថ្មីត្រូវបានបន្ថែម។');
    }

    public function edit(Customer $customer)
{
    return view('customer_form', [
        'customer' => $customer,
        'types'    => \App\Models\CustomerType::orderBy('name')->get(),  // ← ត្រូវប្រាកដមាន
    ]);
}

    public function update(Request $request, Customer $customer)
    {
        $customer->update($this->validateCustomer($request));
        return redirect()->route('customers.index')->with('status', 'អតិថិជនត្រូវបានកែប្រែ។');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return back()->with('status', 'អតិថិជនត្រូវបានលុប។');
    }

    // AJAX purchase history
    public function historyJson(Customer $customer)
    {
        $invoices = \App\Models\Sale::where('customer_id', $customer->id)
            ->with('items.product')
            ->latest('sale_date')->limit(30)->get()
            ->map(function ($s) {
                $daysUntil = null;
                if ($s->credit > 0 && $s->due_date) {
                    $daysUntil = now()->startOfDay()->diffInDays($s->due_date->startOfDay(), false);
                }
                return [
                    'id' => $s->id,
                    'invoice_no' => $s->invoice_no,
                    'date' => $s->sale_date->format('M d, Y · H:i'),
                    'status' => $s->credit > 0 ? 'pending' : 'paid',
                    'total' => $s->total,
                    'paid' => $s->paid,
                    'credit' => $s->credit,
                    'due_date' => $s->due_date ? $s->due_date->format('d/m/Y') : null,
                    'days_until' => $daysUntil,
                    'is_urgent' => $daysUntil !== null && $daysUntil >= 0 && $daysUntil <= 7,
                    'summary' => $s->items->map(fn($i) => ($i->product->name ?? '') . ' (x' . $i->qty . ')')->take(2)->implode(', '),
                ];
            });

        $totalDebt = \App\Models\Sale::where('customer_id', $customer->id)->sum('credit');

        return response()->json([
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'initials' => strtoupper(substr($customer->name, 0, 2)),
                'since' => $customer->created_at->format('M Y'),
                'total_debt' => $totalDebt,
            ],
            'invoices' => $invoices,
        ]);
    }

    // ===== Full statement page (all invoices, printable) =====
    public function history(Customer $customer)
    {
        $invoices = \App\Models\Sale::where('customer_id', $customer->id)
            ->with('items.product', 'debt.payments')
            ->latest('sale_date')->get()
            ->map(function ($s) {
                // "Repaid" means the debt is fully settled — not just the initial deposit at sale time.
                $lastPayment = $s->credit <= 0 ? $s->debt?->payments->sortByDesc('payment_date')->first() : null;
                return [
                    'id' => $s->id,
                    'invoice_no' => $s->invoice_no,
                    'date' => $s->sale_date->format('d/m/Y H:i'),
                    'status' => $s->credit > 0 ? 'pending' : 'paid',
                    'total' => $s->total,
                    'paid' => $s->paid,
                    'credit' => $s->credit,
                    'due_date' => $s->due_date ? $s->due_date->format('d/m/Y') : null,
                    'items' => $s->items->map(fn($i) => ($i->product->name ?? '-') . ' (x' . $i->qty . ')')->implode(', '),
                    'repaid_at' => $lastPayment ? $lastPayment->payment_date->format('d/m/Y H:i') : null,
                ];
            });

        return view('customer_history', [
            'customer' => $customer,
            'invoices' => $invoices,
            'totals' => [
                'purchased' => $invoices->sum('total'),
                'paid' => $invoices->sum('paid'),
                'debt' => $invoices->sum('credit'),
                'count' => $invoices->count(),
            ],
        ]);
    }

    // ===== Repay (សងបំណុលក្នុង invoice មួយ) =====
    public function repay(Request $request, \App\Models\Sale $sale)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:' . $sale->credit],
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($data, $sale) {
            $payAmount = $data['amount'];

            // 1. Update sale: paid +, credit -
            $sale->increment('paid', $payAmount);
            $sale->decrement('credit', $payAmount);

            // 2. Update debt (បើមាន)
            $debt = \App\Models\Debt::where('sale_id', $sale->id)->first();
            if ($debt) {
                $debt->increment('paid_amount', $payAmount);
                $debt->decrement('remaining_amount', $payAmount);
                if ($debt->remaining_amount <= 0) {
                    $debt->update(['status' => 'paid']);
                } else {
                    $debt->update(['status' => 'partial']);
                }
            }

            // 3. Record payment
            \App\Models\Payment::create([
                'debt_id' => $debt->id ?? null,
                'user_id' => auth()->id(),
                'reference_no' => 'PAY-' . str_pad(\App\Models\Payment::max('id') + 1, 4, '0', STR_PAD_LEFT),
                'amount' => $payAmount,
                'direction' => 'in',
                'payment_method' => 'cash',
                'payment_date' => now(),
            ]);

            // 4. Update customer balance
            $customer = Customer::find($sale->customer_id);
            if ($customer) {
                $customer->decrement('balance', $payAmount);
                $customer->update(['last_payment_date' => now()]);
            }
        });

        return response()->json([
            'success' => true,
            'new_credit' => $sale->fresh()->credit,
            'message' => 'បានទទួលការសង $' . number_format($data['amount'], 2),
        ]);
    }

    protected function validateCustomer(Request $request)
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            // 'email' => ['nullable', 'email', 'max:150'],
            'customer_type_id' => ['nullable', 'exists:customer_type,id'],
            'credit_limit' => ['nullable', 'numeric', 'min:0'],
            'address' => ['nullable', 'string'],
            'note' => ['nullable', 'string'],
        ]);
    }
}