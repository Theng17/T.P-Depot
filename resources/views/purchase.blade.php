<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>ការទិញចូល — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/purchases.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="layout">
    @include('partials.purchase_sidebar')

    <main class="main">
        @if (session('status')) <div class="flash">{{ session('status') }}</div> @endif
        @if (session('error')) <div class="flash flash-error">{{ session('error') }}</div> @endif

        <header class="page-head">
            <div>
                <h1 class="page-title">ការទិញចូល</h1>
                <p class="page-sub">ការទិញទំនិញចូលពីអ្នកផ្គត់ផ្គង់ និងបំណុលដែលយើងជំពាក់</p>
            </div>
            <div class="head-actions">
                <form method="GET" action="{{ route('purchases.index') }}" class="search">
                    <input type="text" name="search" value="{{ $searchTerm }}" placeholder="ស្វែងរកលេខយោង / អ្នកផ្គត់ផ្គង់...">
                </form>
                <a href="{{ route('purchases.create') }}" class="add-btn">+ ការទិញចូលថ្មី</a>
            </div>
        </header>

        @php $isStockKeeper = auth()->user()->isStockKeeper(); @endphp

        <section class="stats">
            <div class="stat-card"><div class="stat-label">ការបញ្ជាទិញសរុប</div><div class="stat-value">{{ $stats['count'] }}</div></div>
            @if ($isStockKeeper)
                <div class="stat-card">
                    <div class="stat-label">អ្នកគ្រប់គ្រងស្តុក</div>
                    <div class="stat-value">{{ auth()->user()->name }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">ការបញ្ជាទិញខែនេះ</div>
                    <div class="stat-row">
                        <div class="stat-value">{{ $stats['ordersThisMonth'] }}</div>
                        <span class="badge {{ $stats['ordersGrowthPercent'] >= 0 ? 'up' : 'down' }}">
                            {{ $stats['ordersGrowthPercent'] >= 0 ? '↑' : '↓' }} {{ number_format(abs($stats['ordersGrowthPercent']), 1) }}%
                        </span>
                    </div>
                    <div class="sub">ធៀបនឹងខែមុន</div>
                </div>
            @else
                <div class="stat-card"><div class="stat-label">ការទិញសរុប</div><div class="stat-value">${{ number_format($stats['total'], 2) }}</div></div>
                <div class="stat-card"><div class="stat-label">ខែនេះ</div><div class="stat-value">${{ number_format($stats['thisMonth'], 2) }}</div></div>
                <div class="stat-card"><div class="stat-label">យើងជំពាក់ (នៅសល់)</div><div class="stat-value orange">${{ number_format($stats['debt'], 2) }}</div></div>
            @endif
        </section>

        <div class="panel">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>លេខយោង</th>
                        <th>អ្នកផ្គត់ផ្គង់</th>
                        <th>កាលបរិច្ឆេទ</th>
                        @unless ($isStockKeeper)
                        <th>សរុប</th>
                        <th>បានបង់</th>
                        <th>បំណុល</th>
                        <th>ស្ថានភាព</th>
                        @endunless
                        <th>សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($purchases as $p)
                        <tr>
                            <td><a href="{{ route('purchases.show', $p['id']) }}" class="ref-link">{{ $p['reference_no'] }}</a></td>
                            <td>
                                <div class="strong">{{ $p['supplier'] }}</div>
                                <div class="sub">By {{ $p['keeper'] }}</div>
                            </td>
                            <td>{{ $p['date'] }}</td>
                            @unless ($isStockKeeper)
                            <td class="strong">${{ number_format($p['total'], 2) }}</td>
                            <td>${{ number_format($p['paid'], 2) }}</td>
                            <td>
                                @if ($p['debt'] > 0)
                                    <span class="debt-tag">${{ number_format($p['debt'], 2) }}</span>
                                    @if ($p['due_date']) <div class="sub">📅 {{ $p['due_date'] }}</div> @endif
                                @else
                                    <span class="no-debt">គ្មានបំណុល</span>
                                @endif
                            </td>
                            <td><span class="badge badge-{{ $p['status'] }}">{{ strtoupper($p['status']) }}</span></td>
                            @endunless
                            <td>
                                <a href="{{ route('purchases.show', $p['id']) }}" class="act-view">មើល</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $isStockKeeper ? 4 : 8 }}" class="empty-row">មិនទាន់មានការទិញចូល</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="table-footer">Showing {{ count($purchases) }} purchases</div>
        </div>
    </main>
</div>
<script src="{{ asset('js/purchases.js') }}"></script>
    <script src="{{ asset('js/list-refresh.js') }}"></script>
</body>
</html>