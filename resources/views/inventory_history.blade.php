<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>Stock History — {{ $product->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="logo"><img src="{{ asset('image/logo.png') }}" alt="T.P Depot" class="logo-img"><span class="logo-text">T.P Depot</span></div>
        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="nav-item"><span class="nav-ic">▦</span> ផ្ទាំងគ្រប់គ្រង</a>
            @if (auth()->user()->isAdmin() || auth()->user()->isStockKeeper())
            <a href="{{ route('inventory.index') }}" class="nav-item active"><span class="nav-ic">▤</span> ស្តុកទំនិញ</a>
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
            <h1 class="page-title">Stock History — {{ $product->name }}</h1>
            <a href="{{ route('inventory.index') }}" class="back-link" style="margin-left:auto">← ត្រឡប់ក្រោយ</a>
        </header>

        <div class="panel">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>កាលបរិច្ឆេទ</th>
                        <th>ប្រភេទ</th>
                        <th class="text-right">ចំនួន</th>
                        <th class="text-right">មុន</th>
                        <th class="text-right">ក្រោយ</th>
                        <th>តាមអ្នកប្រើប្រាស់</th>
                        <th>កំណត់ចំណាំ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movements as $m)
                        <tr>
                            <td class="td-muted">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="tag {{ $m->type === 'restock' ? 'tag-ok' : 'tag-warning' }}">
                                    {{ strtoupper($m->type) }}
                                </span>
                            </td>
                            <td class="text-right qty-value" style="color:{{ $m->qty > 0 ? '#10b981' : '#ef4444' }}">
                                {{ $m->qty > 0 ? '+' : '' }}{{ number_format($m->qty) }}
                            </td>
                            <td class="text-right td-muted">{{ number_format($m->stock_before) }}</td>
                            <td class="text-right td-name">{{ number_format($m->stock_after) }}</td>
                            <td>{{ $m->user->name ?? '-' }}</td>
                            <td class="td-muted">{{ $m->note ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-row">មិនទាន់មានប្រវត្តិ</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="table-footer">
                {{ $movements->links() }}
            </div>
        </div>
    </main>
</div>
</body>
</html>