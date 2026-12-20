<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>Restock — {{ $product->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="logo"><img src="{{ asset('image/logo.png') }}" alt="T.P Depot" class="logo-img"><span class="logo-text">T.P Depot</span></div>
        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> Dashboard</a>
            @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
            <a href="{{ route('inventory.index') }}" class="nav-item active"><span class="nav-ic">▤</span> Inventory</a>
            <a href="{{ route('purchases.index') }}" class="nav-item"><span class="nav-ic">📥</span> Purchases</a>
            <a href="{{ route('suppliers.index') }}" class="nav-item"><span class="nav-ic">🚚</span> Suppliers</a>
            @endif
            @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
            <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> Sales</a>
            <a href="{{ route('customers.index') }}" class="nav-item"><span class="nav-ic">👥</span> Customers</a>
            @endif
            @if (auth()->user()->isAdmin())
            <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> Reports</a>
            <div class="nav-section">ADMIN CONTROL</div>
            <a href="{{ route('settings.index') }}" class="nav-item"><span class="nav-ic">⚙</span> Settings</a>
            @endif
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit" class="logout-btn">⏻ Logout</button>
        </form>
    </aside>

    <main class="main">
        <header class="topbar">
            <h1 class="page-title">Restock Product</h1>
            <a href="{{ route('inventory.index') }}" class="back-link" style="margin-left:auto">← Back</a>
        </header>

        <div class="panel form-panel">
            @if ($errors->any())
                <div class="alert-error">
                    <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            {{-- Current product info --}}
            <div class="restock-info">
                <div class="restock-product">
                    <div class="product-ic">📦</div>
                    <div>
                        <div class="product-name">{{ $product->name }}</div>
                        <div class="product-sku">SKU: {{ $product->code }}</div>
                    </div>
                </div>
                <div class="current-stock">
                    <span class="stock-label">Current Stock</span>
                    <span class="stock-num {{ $product->stock_qty <= $product->stock_alert ? 'low' : '' }}">
                        {{ number_format($product->stock_qty) }} {{ $product->unit }}
                    </span>
                </div>
            </div>

            <form method="POST" action="{{ route('inventory.restock', $product->id) }}">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>Quantity to Add *</label>
                        <input type="text" inputmode="decimal" data-numeric name="qty" value="{{ old('qty') }}"
                               placeholder="Enter quantity" required autofocus>
                    </div>
                    <div class="form-group">
                        <label>New Cost Price ($) <small>(optional)</small></label>
                        <input type="text" inputmode="decimal" data-numeric name="cost_price"
                               value="{{ old('cost_price', $product->cost_price) }}">
                    </div>
                    <div class="form-group full">
                        <label>Note <small>(optional)</small></label>
                        <input type="text" name="note" value="{{ old('note') }}"
                               placeholder="ឧ. ទិញពី Supplier A, batch #123">
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('inventory.index') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-save">+ Add Stock</button>
                </div>
            </form>
        </div>
    </main>
</div>



<script src="{{ asset('js/numeric-input.js') }}"></script>
<script src="{{ asset('js/restock.js') }}"></script>
</body>
</html>