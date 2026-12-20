<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ប្រវត្តិរូបរបស់ខ្ញុំ — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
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
                <a href="{{ route('customers.index') }}" class="nav-item"><span class="nav-ic">👥</span> អតិថិជន</a>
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
            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            <header class="page-head">
                <h1 class="page-title">ប្រវត្តិរូបរបស់ខ្ញុំ</h1>
                <p class="page-sub">ប្ដូររូបភាពប្រវត្តិរូបរបស់អ្នក</p>
            </header>

            @if ($errors->any())
                <div class="alert-error">
                    <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="panel profile-panel">
                <div class="avatar-preview">
                    @if ($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}">
                    @else
                        <span>{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                    @endif
                </div>

                <div class="profile-details">
                    <div class="profile-detail-name">{{ $user->name }}</div>
                    <div class="profile-detail-role">{{ strtoupper($user->role) }}</div>
                    <div class="profile-detail-email">{{ $user->email }}</div>
                </div>

                <form method="POST" action="{{ route('profile.updateName') }}" class="avatar-form">
                    @csrf
                    <div class="form-group">
                        <label>ឈ្មោះ *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <button type="submit" class="btn-save">រក្សាទុកឈ្មោះ</button>
                </form>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="avatar-form">
                    @csrf
                    <div class="form-group">
                        <label>ជ្រើសរើសរូបភាពថ្មី *</label>
                        <input type="file" name="avatar" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn-save">ផ្ទុករូបថតឡើង</button>
                </form>
            </div>
        </main>
    </div>
</body>

</html>
