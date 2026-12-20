<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>{{ $user ? 'Edit' : 'Add' }} User — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="logo"><img src="{{ asset('image/logo.png') }}" alt="T.P Depot" class="logo-img"><span class="logo-text">T.P Depot</span></div>
        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> Dashboard</a>
            @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
            <a href="{{ route('inventory.index') }}" class="nav-item"><span class="nav-ic">▤</span> Inventory</a>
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
            <a href="{{ route('settings.index') }}" class="nav-item active"><span class="nav-ic">⚙</span> Settings</a>
            @endif
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit" class="logout-btn">⏻ Logout</button>
        </form>
    </aside>

    <main class="main">
        <header class="page-head">
            <h1 class="page-title">{{ $user ? 'Edit User' : 'Add New User' }}</h1>
            <a href="{{ route('users.index') }}" class="back-link" style="margin-left:auto">← Back</a>
        </header>

        @if ($errors->any())
            <div class="alert-error">
                <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="form-panel">
            <form method="POST"
                  action="{{ $user ? route('users.update', $user->id) : route('users.store') }}" autocomplete="off">
                @csrf
                @if ($user) @method('PUT') @endif

                <div class="form-grid">
                    <div class="form-group full">
                        <label>Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" autocomplete="off" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" autocomplete="off" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label>Role *</label>
                        <select name="role" required>
                            <option value="">-- Select Role --</option>
                            <option value="cashier" {{ old('role', $user->role ?? '') === 'cashier' ? 'selected' : '' }}>Cashier</option>
                            <option value="stock_keeper" {{ old('role', $user->role ?? '') === 'stock_keeper' ? 'selected' : '' }}>Stock Keeper</option>
                        </select>
                    </div>
                    @if ($user)
                        <div class="form-group">
                            <label>Status</label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" value="1" {{ ($user->is_active ?? true) ? 'checked' : '' }}>
                                Active (អាច login)
                            </label>
                        </div>
                    @endif
                    <div class="form-group">
                        <label>Password {{ $user ? '(ទុកទទេ បើមិនប្ដូរ)' : '*' }}</label>
                        <input type="password" name="password" autocomplete="new-password" {{ $user ? '' : 'required' }}>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password {{ $user ? '' : '*' }}</label>
                        <input type="password" name="password_confirmation" autocomplete="new-password" {{ $user ? '' : 'required' }}>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('users.index') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-save">{{ $user ? 'Update' : 'Create' }} User</button>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>