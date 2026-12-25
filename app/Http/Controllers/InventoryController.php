<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category') && $request->category !== 'all') {
            $query->whereHas('category', fn($q) => $q->where('name', $request->category));
        }

        // បង្ហាញទាំងអស់ (គ្មាន pagination)
        $allProducts = $query->orderBy('name')->get();

        $products = $allProducts->map(fn($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'sku' => $p->code,
            'category' => $p->category->name ?? '-',
            'quantity' => rtrim(rtrim(number_format($p->stock_qty, 2), '0'), '.') . ' ' . $p->unit,
            'old_quantity' => rtrim(rtrim(number_format($p->stock_old_qty, 2), '0'), '.') . ' ' . $p->unit,
            'new_quantity' => rtrim(rtrim(number_format($p->stock_new_qty, 2), '0'), '.') . ' ' . $p->unit,
            'note' => $p->stock_qty <= $p->stock_alert ? 'Min Threshold: ' . $p->stock_alert : 'In Stock',
            'low' => $p->stock_qty <= $p->stock_alert,
            'price' => $p->sell_price,
            'is_active' => $p->is_active,
        ]);

        $productsByCategory = $allProducts
            ->groupBy(fn($p) => $p->category->name ?? 'Uncategorized')
            ->sortKeys();

        return view('inventory', [
            'products' => $products,
            'categories' => Category::orderBy('name')->pluck('name')->toArray(),
            'categoryList' => Category::withCount('products')->orderBy('name')->get(),
            'productsByCategory' => $productsByCategory,
            'activeCategory' => $request->category ?? 'all',
            'searchTerm' => $request->search ?? '',
            'total' => $allProducts->count(),
        ]);
    }

    public function create()
    {
        return view('inventory_form', [
            'product' => null,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['code'] = $data['code'] ?? $this->generateSku($data['name']);
        $data['stock_qty'] = 0;

        if (auth()->user()->isStockKeeper()) {
            // ស្តុកគ្រប់គ្រងមិនកំណត់តម្លៃ — Admin នឹងកំណត់តម្លៃនៅពេលក្រោយតាម Edit
            $data['cost_price'] = $data['cost_price'] ?? 0;
            $data['sell_price'] = $data['sell_price'] ?? 0;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);
        }

        Product::create($data);

        return redirect()->route('inventory.index')
            ->with('status', 'ផលិតផលថ្មីត្រូវបានបន្ថែម។');
    }

    public function edit(Product $product)
    {
        return view('inventory_form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product->id);
        $stockQty = $data['stock_qty'];
        unset($data['stock_qty']);

        if (auth()->user()->isStockKeeper()) {
            // ស្តុកគ្រប់គ្រងមិនកែប្រែតម្លៃ — រក្សាតម្លៃដើមរបស់ផលិតផល
            $data['cost_price'] = $data['cost_price'] ?? $product->cost_price;
            $data['sell_price'] = $data['sell_price'] ?? $product->sell_price;
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);
        }

        $product->setStockTotal((float) $stockQty);
        $product->update($data + [
            'stock_qty' => $product->stock_qty,
            'stock_old_qty' => $product->stock_old_qty,
            'stock_new_qty' => $product->stock_new_qty,
        ]);

        return redirect()->route('inventory.index')
            ->with('status', 'ផលិតផលត្រូវបានកែប្រែ។');
    }

    public function destroy(Product $product)
    {
        try {
            $product->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return back()->withErrors([
                    'delete' => 'មិនអាចលុបបានទេ — ផលិតផលនេះមានប្រវត្តិលក់រួចហើយ។ សូម Deactivate ជំនួសវិញ។',
                ]);
            }

            throw $e;
        }

        return back()->with('status', 'ផលិតផលត្រូវបានលុប។');
    }

    public function toggleActive(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        return back()->with('status', $product->is_active
            ? 'ផលិតផលត្រូវបានបើកឲ្យប្រើប្រាស់វិញ។'
            : 'ផលិតផលត្រូវបានបិទ (Deactivate)។');
    }

    protected function validateProduct(Request $request, $ignoreId = null)
    {
        $rules = [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:200'],
            'code' => ['nullable', 'string', 'max:50', 'unique:products,code,' . $ignoreId],
            'unit' => ['required', 'string', 'max:30'],
            'stock_alert' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];

        // ស្តុកគ្រប់គ្រងមិនកំណត់តម្លៃ (Cost/Sell Price) — Admin ជាអ្នកកំណត់
        if (auth()->user()->isStockKeeper()) {
            $rules['cost_price'] = ['nullable', 'numeric', 'min:0'];
            $rules['sell_price'] = ['nullable', 'numeric', 'min:0'];
        } else {
            $rules['cost_price'] = ['required', 'numeric', 'min:0', 'lt:sell_price'];
            $rules['sell_price'] = ['required', 'numeric', 'min:0', 'gt:cost_price'];
        }

        // Stock Quantity is only editable when editing an existing product —
        // new products start at 0 and gain stock only through Restock (so it stays audited).
        if ($ignoreId) {
            $rules['stock_qty'] = ['required', 'numeric', 'min:0'];
        }

        return $request->validate($rules, [
            'required' => 'សូមបំពេញព័ត៌មាននេះ — មិនអាចទុកទទេបានទេ។',
            'cost_price.lt' => 'តម្លៃដើម (Cost Price) ត្រូវតែតិចជាងតម្លៃលក់ (Sell Price)។',
        ]);
    }
    /**
     * Show restock form for a product.
     */
    public function restockForm(Product $product)
    {
        return view('inventory_restock', [
            'product' => $product,
        ]);
    }

    /**
     * Add stock to a product (restock).
     */
    // បន្ថែម import នៅខាងលើ class
    

    /**
     * Add stock to a product (restock) + record history.
     */
    public function restock(Request $request, Product $product)
    {
        $data = $request->validate([
            'qty' => ['required', 'numeric', 'min:0.01'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $product) {
            $product = Product::lockForUpdate()->findOrFail($product->id);
            $before = $product->stock_qty;

            // 1. បន្ថែមស្តុក
            $product->receiveNewStock((float) $data['qty']);
            $product->cost_price = $data['cost_price'] ?? $product->cost_price;
            $product->save();
            $after = $product->stock_qty;

            // 2. កត់ត្រាប្រវត្តិ (history log)
            \App\Models\StockMovement::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => 'restock',
                'qty' => $data['qty'],
                'stock_before' => $before,
                'stock_after' => $after,
                'cost_price' => $data['cost_price'] ?? $product->cost_price,
                'note' => $data['note'] ?? null,
            ]);
        });

        return redirect()->route('inventory.index')
            ->with('status', "បានបន្ថែមស្តុក {$data['qty']} {$product->unit} ទៅ {$product->name}។");
    }

    /**
     * Show restock history for a product.
     */
    public function history(Product $product)
    {
        $movements = \App\Models\StockMovement::with('user')
            ->where('product_id', $product->id)
            ->latest()
            ->paginate(15);

        return view('inventory_history', [
            'product' => $product,
            'movements' => $movements,
        ]);
    }
    protected function generateSku(string $name): string
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $name), 0, 3));
        return $prefix . '-' . strtoupper(substr(uniqid(), -6));
    }
}