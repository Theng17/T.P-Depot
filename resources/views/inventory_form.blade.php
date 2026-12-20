<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>{{ $product ? 'Edit' : 'Add' }} Product — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>

<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="logo">
                <img src="{{ asset('image/logo.png') }}" alt="T.P Depot" class="logo-img">
                <span class="logo-text">T.P Depot</span>
            </div>
            <nav class="nav">
                <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> ផ្ទាំងគ្រប់គ្រង</a>
                @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
                <a href="{{ route('inventory.index') }}" class="nav-item active"><span class="nav-ic">▤</span>
                    ស្តុកទំនិញ</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
                <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> ការលក់</a>
                <a href="{{ route('customers.index') }}" class="nav-item"><span class="nav-ic">👥</span> អតិថិជន</a>
                @endif
                @if (auth()->user()->isAdmin())
                <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> របាយការណ៍</a>
                <div class="nav-section">ការគ្រប់គ្រងអ្នកគ្រប់គ្រង</div>
                <a href="{{ route('settings.index') }}" class="nav-item"><span class="nav-ic">⚙</span> ការកំណត់</a>
                @endif
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="logout">
                @csrf
                <button type="submit" class="logout-btn">⏻ ចាកចេញ</button>
            </form>
        </aside>

        <main class="main">
            <header class="topbar">
                <h1 class="page-title">{{ $product ? 'Edit Product' : 'Add New Product' }}</h1>
                <a href="{{ route('inventory.index') }}" class="back-link" style="margin-left:auto">← ត្រឡប់ក្រោយ</a>
            </header>

            <div class="panel form-panel">
                @if ($errors->any())
                    <div class="alert-error">
                        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST"
                    action="{{ $product ? route('inventory.update', $product->id) : route('inventory.store') }}"
                    enctype="multipart/form-data">
                    @csrf
                    @if ($product) @method('PUT') @endif

                    <div class="form-grid">
                        <div class="form-group full">
                            <label>ឈ្មោះផលិតផល *</label>
                            <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required>
                        </div>
                        <div class="form-group full">
                            <label>រូបភាពផលិតផល</label>
                            @if ($product && $product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    style="width:80px;height:80px;object-fit:cover;border-radius:8px;margin-bottom:8px;">
                            @endif
                            <input type="file" name="image" accept="image/*">
                        </div>
                        <div class="form-group">
                            <label>ប្រភេទ *</label>
                            <select name="category_id" required>
                                <option value="">-- ជ្រើសរើស --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label> SKU / កូដ</label>
                            <input type="text" name="code" value="{{ old('code', $product->code ?? '') }}"
                                placeholder="ស្វ័យប្រវត្តិ បើទទេ">
                        </div>
                        <div class="form-group">
                            <label>ឯកតា *</label>
                            <input type="text" name="unit" value="{{ old('unit', $product->unit ?? '') }}"
                                placeholder="ឧ. ថង់ ឯកតា ដុំ..." required>
                        </div>
                        @if ($product)
                            <div class="form-group">
                                <label>បរិមាណស្តុក *</label>
                                <input type="text" inputmode="decimal" data-numeric name="stock_qty"
                                    value="{{ old('stock_qty', $product->stock_qty ?? '') }}" placeholder="0" required>
                            </div>
                        @endif
                        @unless (auth()->user()->isStockKeeper())
                        <div class="form-group">
                            <label>តម្លៃដើម ($) *</label>
                            <input type="text" inputmode="decimal" data-numeric name="cost_price"
                                value="{{ old('cost_price', $product->cost_price ?? '') }}" placeholder="0.00" required>
                        </div>
                        <div class="form-group">
                            <label>តម្លៃលក់ ($) *</label>
                            <input type="text" inputmode="decimal" data-numeric name="sell_price"
                                value="{{ old('sell_price', $product->sell_price ?? '') }}" placeholder="0.00" required>
                        </div>
                        @endunless
                        <div class="form-group">
                            <label>ជូនដំណឹងស្តុកទាប *</label>
                            <input type="text" inputmode="numeric" data-numeric="integer" name="stock_alert"
                                value="{{ old('stock_alert', $product->stock_alert ?? 10) }}" required>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('inventory.index') }}" class="btn-cancel">បោះបង់</a>
                        <button type="submit" class="btn-save">{{ $product ? 'Update' : 'Save' }} Product</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script src="{{ asset('js/numeric-input.js') }}"></script>
</body>

</html>