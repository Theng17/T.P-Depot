<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query()->withCount('purchases')->withSum('purchases', 'total');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('phone', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%"));
        }

        $suppliers = $query->orderBy('name')->get()->map(fn($s) => [
            'id'              => $s->id,
            'name'            => $s->name,
            'initials'        => strtoupper(mb_substr($s->name, 0, 2)),
            'phone'           => $s->phone ?? '-',
            'email'           => $s->email ?? '-',
            'address'         => $s->address ?? '',
            'note'            => $s->note ?? '',
            'orders'          => $s->purchases_count,
            'total_purchased' => $s->purchases_sum_total ?? 0,
            'balance'         => $s->balance,
        ]);

        return view('supplier', [
            'suppliers'  => $suppliers,
            'searchTerm' => $request->search ?? '',
            'stats'      => [
                'total'        => Supplier::count(),
                'purchased'    => Purchase::sum('total'),
                'outstanding'  => Supplier::sum('balance'),
                'newThisMonth' => Supplier::whereMonth('created_at', now()->month)
                                    ->whereYear('created_at', now()->year)->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        Supplier::create($this->validated($request));
        return redirect()->route('suppliers.index')->with('status', 'អ្នកផ្គត់ផ្គង់ថ្មីត្រូវបានបន្ថែម។');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($this->validated($request));
        return redirect()->route('suppliers.index')->with('status', 'អ្នកផ្គត់ផ្គង់ត្រូវបានកែប្រែ។');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->purchases()->exists()) {
            return back()->with('error', 'មិនអាចលុបបាន ព្រោះអ្នកផ្គត់ផ្គង់នេះមានប្រវត្តិទិញចូល។');
        }
        $supplier->delete();
        return back()->with('status', 'អ្នកផ្គត់ផ្គង់ត្រូវបានលុប។');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'    => ['required', 'string', 'max:150'],
            'phone'   => ['nullable', 'string', 'max:20'],
            'email'   => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string'],
            'note'    => ['nullable', 'string'],
        ]);
    }
}