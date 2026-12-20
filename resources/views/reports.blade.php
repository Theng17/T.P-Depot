<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>របាយការណ៍ និងការវិភាគ — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/reports.css') }}">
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
                <a href="{{ route('reports.index') }}" class="nav-item active"><span class="nav-ic">📄</span>
                    របាយការណ៍</a>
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

        {{-- Main --}}
        <main class="main">
            <header class="topbar">
                <h1 class="page-title">របាយការណ៍ និងការវិភាគ</h1>
                <div class="topbar-actions">
                    <form method="GET" action="{{ route('reports.index') }}" class="date-range">
                        <span class="date-ic">📅</span>
                        <select name="period" onchange="this.form.submit()">
                            <option value="today" {{ $period === 'today' ? 'selected' : '' }}>ថ្ងៃនេះ</option>
                            <option value="month" {{ $period === 'month' ? 'selected' : '' }}>ខែនេះ</option>
                            <option value="quarter" {{ $period === 'quarter' ? 'selected' : '' }}>ត្រីមាសមុន</option>
                            <option value="year" {{ $period === 'year' ? 'selected' : '' }}>ឆ្នាំនេះ</option>
                        </select>
                    </form>
                    @if (auth()->user()->isAdmin())
                    <a href="{{ route('reports.export', ['period' => $period]) }}"
                        class="btn-export">📄 PDF</a>
                    @endif
                    <a href="{{ route('reports.z') }}" class="btn-export">🖨 របាយការណ៍ Z</a>
                </div>
            </header>

            <div class="content-wrap">
                <div class="reports-col">

                    {{-- Stat cards --}}
                    <section class="stats">
                        <div class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">ចំណូលសរុប</span>
                                <span class="stat-ic green">📈</span>
                            </div>
                            <div class="stat-value">${{ number_format($stats['revenue'], 0) }}</div>
                            <div class="stat-change {{ $stats['revenue_change'] >= 0 ? 'up' : 'down' }}">
                                {{ $stats['revenue_change'] >= 0 ? '▲' : '▼' }} {{ abs($stats['revenue_change']) }}%
                                <span>{{ $comparisonLabel }}</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">ប្រាក់ចំណេញដុល (%)</span>
                                <span class="stat-ic orange">%</span>
                            </div>
                            <div class="stat-value">{{ $stats['margin'] }}%</div>
                            <div class="stat-change {{ $stats['margin_change'] >= 0 ? 'up' : 'down' }}">
                                {{ $stats['margin_change'] >= 0 ? '▲' : '▼' }} {{ abs($stats['margin_change']) }}%
                                <span>{{ $comparisonLabel }}</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">ការបញ្ជាទិញសរុប</span>
                                <span class="stat-ic blue">🛒</span>
                            </div>
                            <div class="stat-value">{{ number_format($stats['orders']) }}</div>
                            <div class="stat-change {{ $stats['orders_change'] >= 0 ? 'up' : 'down' }}">
                                {{ $stats['orders_change'] >= 0 ? '▲' : '▼' }} {{ abs($stats['orders_change']) }}%
                                <span>{{ $comparisonLabel }}</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-top">
                                <span class="stat-label">តម្លៃមធ្យមក្នុងមួយការបញ្ជាទិញ</span>
                                <span class="stat-ic purple">📋</span>
                            </div>
                            <div class="stat-value">${{ number_format($stats['avg_order'], 2) }}</div>
                            <div class="stat-change {{ $stats['avg_change'] >= 0 ? 'up' : 'down' }}">
                                {{ $stats['avg_change'] >= 0 ? '▲' : '▼' }} {{ abs($stats['avg_change']) }}%
                                <span>{{ $comparisonLabel }}</span>
                            </div>
                        </div>
                    </section>

                    {{-- Charts --}}
                    <section class="charts">
                        <div class="panel chart-panel">
                            <div class="panel-head">
                                <div>
                                    <h2 class="panel-title">ទិដ្ឋភាពចំណូល</h2>
                                    <p class="panel-sub">Sales vs. Profit — {{ $comparisonLabel }}</p>
                                </div>
                            </div>
                            <div class="chart-box">
                                <canvas id="trendChart"></canvas>
                            </div>
                        </div>

                        <div class="panel">
                            <div class="panel-head">
                                <div>
                                    <h2 class="panel-title">ការបែងចែកចំណូលតាមប្រភេទ</h2>
                                    <p class="panel-sub">{{ $comparisonLabel }}</p>
                                </div>
                            </div>
                            <div class="donut-wrap">
                                <canvas id="categoryChart"></canvas>
                            </div>
                            <div class="donut-legend" id="donutLegend"></div>
                        </div>
                    </section>

                    {{-- Top selling --}}
                    <section class="panel">
                        <div class="panel-head">
                            <h2 class="panel-title">សម្ភារៈលក់ដាច់បំផុត</h2>
                            <a href="{{ route('inventory.index') }}" class="link">មើលទាំងអស់</a>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ផលិតផល</th>
                                    <th>ប្រភេទ</th>
                                    <th>ចំនួនបានលក់</th>
                                    <th>ចំណូល</th>
                                    <th>ប្រាក់ចំណេញ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topProducts as $p)
                                    <tr>
                                        <td>
                                            <div class="product-cell">
                                                <div class="product-ic">📦</div>
                                                <div>
                                                    <div class="product-name">{{ $p['name'] }}</div>
                                                    <div class="product-sku">SKU: {{ $p['sku'] }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $p['category'] }}</td>
                                        <td>{{ number_format($p['qty']) }} {{ $p['unit'] }}</td>
                                        <td class="revenue">${{ number_format($p['revenue'], 2) }}</td>
                                        <td class="margin">{{ $p['margin'] }}%</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="empty-row">មិនទាន់មានទិន្នន័យលក់</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </section>
                </div>

                {{-- Right sidebar: Quick filters + Inventory snapshot --}}
                <aside class="side-panel">
                    <div class="side-section">
                        <h3 class="side-title">ការច្រោះរហ័ស</h3>
                        <a href="{{ route('reports.index', ['period' => 'today']) }}"
                            class="filter-btn {{ $period === 'today' ? 'active' : '' }}">ថ្ងៃនេះ ›</a>
                        <a href="{{ route('reports.index', ['period' => 'month']) }}"
                            class="filter-btn {{ $period === 'month' ? 'active' : '' }}">ខែនេះ ✓</a>
                        <a href="{{ route('reports.index', ['period' => 'quarter']) }}"
                            class="filter-btn {{ $period === 'quarter' ? 'active' : '' }}">ត្រីមាសមុន ›</a>
                    </div>

                    <div class="side-section">
                        <h3 class="side-title">ទិដ្ឋភាពស្តុក</h3>
                        <div class="snap-row">
                            <span class="snap-dot green"></span>
                            <span class="snap-label">ទំនិញសរុប</span>
                            <span class="snap-value">{{ number_format($snapshot['total_items']) }}</span>
                        </div>
                        <div class="snap-row">
                            <span class="snap-dot orange"></span>
                            <span class="snap-label">ស្តុកទាប</span>
                            <span class="snap-value">{{ $snapshot['low_stock'] }}</span>
                        </div>
                    </div>
                </aside>
            </div>
        </main>
    </div>

    <script>
        window.REPORT_DATA = {
            trend: @json($chartData['trend']),
            category: @json($chartData['category']),
        };
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script src="{{ asset('js/reports.js') }}"></script>
</body>

</html>