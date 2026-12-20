<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>{{ $customer ? 'Edit' : 'Add' }} Customer — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/customers.css') }}">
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
                <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> Dashboard</a>
                @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper() || auth()->user()->isCashier())
                <a href="{{ route('inventory.index') }}" class="nav-item"><span class="nav-ic">▤</span> Inventory</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
                <a href="{{ route('purchases.index') }}" class="nav-item"><span class="nav-ic">📥</span> Purchases</a>
                <a href="{{ route('suppliers.index') }}" class="nav-item"><span class="nav-ic">🚚</span> Suppliers</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
                <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> Sales</a>
                <a href="{{ route('customers.index') }}" class="nav-item active"><span class="nav-ic">👥</span>
                    Customers</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
                <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> Reports</a>
                @endif
                @if (auth()->user()->isAdmin())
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
                <h1 class="page-title">{{ $customer ? 'Edit Customer' : 'Add New Customer' }}</h1>
                <a href="{{ route('customers.index') }}" class="back-link" style="margin-left:auto">← Back to
                    Customers</a>
            </header>

            <div class="form-panel">
                @if ($errors->any())
                    <div class="alert-error">
                        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST"
                    action="{{ $customer ? route('customers.update', $customer->id) : route('customers.store') }}">
                    @csrf
                    @if ($customer) @method('PUT') @endif

                    <div class="form-grid">
                        <div class="form-group full">
                            <label>Customer Name *</label>
                            <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}"
                                placeholder="+855 ...">
                        </div>
                        <div class="form-group">
                            <label>Customer Type</label>
                            <select name="customer_type_id">
                                <option value="">-- Select --</option>
                                @foreach ($types as $t)
                                    <option value="{{ $t->id }}" {{ old('customer_type_id', $customer->customer_type_id ?? '') == $t->id ? 'selected' : '' }}>
                                        {{ $t->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Credit Limit ($)</label>
                            <input type="text" inputmode="decimal" data-numeric name="credit_limit"
                                value="{{ old('credit_limit', $customer->credit_limit ?? 0) }}">
                        </div>
                        <div class="form-group full">
                            <label>Address</label>
                            <textarea name="address" rows="3">{{ old('address', $customer->address ?? '') }}</textarea>
                        </div>
                        <div class="form-group full">
                            <label>Note</label>
                            <textarea name="note" rows="3">{{ old('note', $customer->note ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('customers.index') }}" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-save">{{ $customer ? 'Update' : 'Save' }} Customer</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script src="{{ asset('js/numeric-input.js') }}"></script>
</body>

</html>