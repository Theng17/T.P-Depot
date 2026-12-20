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
                <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> ផ្ទាំងគ្រប់គ្រង</a>
                @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper() || auth()->user()->isCashier())
                <a href="{{ route('inventory.index') }}" class="nav-item"><span class="nav-ic">▤</span> ស្តុកទំនិញ</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
                <a href="{{ route('purchases.index') }}" class="nav-item"><span class="nav-ic">📥</span> ការទិញចូល</a>
                <a href="{{ route('suppliers.index') }}" class="nav-item"><span class="nav-ic">🚚</span> អ្នកផ្គត់ផ្គង់</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
                <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> ការលក់</a>
                <a href="{{ route('customers.index') }}" class="nav-item active"><span class="nav-ic">👥</span>
                    អតិថិជន</a>
                @endif
                @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
                <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> របាយការណ៍</a>
                @endif
                @if (auth()->user()->isAdmin())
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
                <h1 class="page-title">{{ $customer ? 'Edit Customer' : 'Add New Customer' }}</h1>
                <a href="{{ route('customers.index') }}" class="back-link" style="margin-left:auto">← ត្រឡប់ទៅ
                    អតិថិជន</a>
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
                            <label>ឈ្មោះអតិថិជន *</label>
                            <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" required>
                        </div>
                        <div class="form-group">
                            <label>ទូរស័ព្ទ</label>
                            <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}"
                                placeholder="+855 ...">
                        </div>
                        <div class="form-group">
                            <label>ប្រភេទអតិថិជន</label>
                            <select name="customer_type_id">
                                <option value="">-- ជ្រើសរើស --</option>
                                @foreach ($types as $t)
                                    <option value="{{ $t->id }}" {{ old('customer_type_id', $customer->customer_type_id ?? '') == $t->id ? 'selected' : '' }}>
                                        {{ $t->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>កំណត់ឥណទាន ($)</label>
                            <input type="text" inputmode="decimal" data-numeric name="credit_limit"
                                value="{{ old('credit_limit', $customer->credit_limit ?? 0) }}">
                        </div>
                        <div class="form-group full">
                            <label>អាសយដ្ឋាន</label>
                            <textarea name="address" rows="3">{{ old('address', $customer->address ?? '') }}</textarea>
                        </div>
                        <div class="form-group full">
                            <label>កំណត់ចំណាំ</label>
                            <textarea name="note" rows="3">{{ old('note', $customer->note ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('customers.index') }}" class="btn-cancel">បោះបង់</a>
                        <button type="submit" class="btn-save">{{ $customer ? 'Update' : 'Save' }} Customer</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script src="{{ asset('js/numeric-input.js') }}"></script>
</body>

</html>