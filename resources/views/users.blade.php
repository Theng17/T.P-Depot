<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>គ្រប់គ្រងអ្នកប្រើប្រាស់ — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="layout">

    {{-- Sidebar --}}
    <aside class="sidebar">
        <div class="logo">
            <img src="{{ asset('image/logo.png') }}" alt="T.P Depot" class="logo-img">
            <span class="logo-text">T.P Depot</span>
        </div>
        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> ផ្ទាំងគ្រប់គ្រង</a>
            @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
            <a href="{{ route('inventory.index') }}" class="nav-item"><span class="nav-ic">▤</span> ស្តុកទំនិញ</a>
            <a href="{{ route('purchases.index') }}" class="nav-item"><span class="nav-ic">📥</span> ការទិញចូល</a>
            <a href="{{ route('suppliers.index') }}" class="nav-item"><span class="nav-ic">🚚</span> អ្នកផ្គត់ផ្គង់</a>
            @endif
            @if (auth()->user()->isAdmin() || auth()->user()->isCashier())
            <a href="{{ route('sales.index') }}" class="nav-item"><span class="nav-ic">🛒</span> ការលក់</a>
            <a href="{{ route('customers.index') }}" class="nav-item"><span class="nav-ic">👥</span> អតិថិជន</a>
            @endif
            @if (auth()->user()->isAdmin())
            <a href="{{ route('reports.index') }}" class="nav-item"><span class="nav-ic">📄</span> របាយការណ៍</a>
            <div class="nav-section">ការគ្រប់គ្រងអ្នកគ្រប់គ្រង</div>
            <a href="{{ route('settings.index') }}" class="nav-item active"><span class="nav-ic">⚙</span> ការកំណត់</a>
            @endif
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="logout">
            @csrf
            <button type="submit" class="logout-btn">⏻ ចាកចេញ</button>
        </form>
    </aside>

    {{-- Main --}}
    <main class="main">
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        <header class="page-head">
            <div>
                <h1 class="page-title">គ្រប់គ្រងអ្នកប្រើប្រាស់</h1>
                <p class="page-sub">បង្កើត និងគ្រប់គ្រងអ្នកគិតលុយ និងអ្នកគ្រប់គ្រងស្តុក</p>
            </div>
            <a href="{{ route('users.create') }}" class="add-btn">+ បន្ថែមអ្នកប្រើប្រាស់</a>
        </header>

        <div class="panel">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ឈ្មោះ</th>
                        <th>អ៊ីមែល</th>
                        <th>ទូរស័ព្ទ</th>
                        <th>តួនាទី</th>
                        <th>ស្ថានភាព</th>
                        <th>បង្កើតដោយ</th>
                        <th class="text-right">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar">{{ strtoupper(substr($u['name'], 0, 2)) }}</div>
                                    <span class="user-name">{{ $u['name'] }}</span>
                                </div>
                            </td>
                            <td>{{ $u['email'] }}</td>
                            <td>{{ $u['phone'] }}</td>
                            <td>
                                <span class="role-badge {{ $u['role'] === 'cashier' ? 'role-cashier' : 'role-keeper' }}">
                                    {{ $u['role_label'] }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('users.toggle', $u['id']) }}" style="display:inline">
                                    @csrf
                                    <button type="submit" class="status-badge {{ $u['is_active'] ? 'active' : 'inactive' }}">
                                        {{ $u['is_active'] ? '● Active' : '○ Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="td-muted">{{ $u['created_by'] }}</td>
                            <td class="text-right actions">
                                <a href="{{ route('users.edit', $u['id']) }}" class="act-edit">កែ</a>
                                <form method="POST" action="{{ route('users.destroy', $u['id']) }}" style="display:inline"
                                      onsubmit="return confirm('លុប user នេះ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="act-delete">លុប</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-row">មិនទាន់មានអ្នកប្រើប្រាស់</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>