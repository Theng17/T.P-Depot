<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ផ្ទាំងគ្រប់គ្រង — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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
                <a href="{{ route('dashboard') }}" class="nav-item active"><span class="nav-ic">▦</span> ផ្ទាំងគ្រប់គ្រង</a>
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
            <header class="topbar">
                <div>
                    <h1 class="page-title">ទិដ្ឋភាពទូទៅនៃប្រព័ន្ធ</h1>
                    <p class="page-sub">{{ $greeting }}, {{ $userName }}: Everything is running smoothly.</p>
                </div>
                <div class="topbar-right">
                    <div class="notif-wrap">
                        @php
                            $notifDueSoonCount = auth()->user()->isStockKeeper() ? 0 : ($dueSoonCount ?? 0);
                        @endphp
                        <button class="bell" id="bellBtn">
                            🔔
                            @if (($lowStockCount ?? 0) + $notifDueSoonCount > 0)
                                <span class="bell-badge">{{ $lowStockCount + $notifDueSoonCount }}</span>
                            @endif
                        </button>
                        <div class="notif-dropdown" id="notifDropdown">
                            <div class="notif-head">ការជូនដំណឹង</div>

                            @if (($lowStockCount ?? 0) > 0)
                                <div class="notif-section">
                                    <div class="notif-section-title">⚠ Low Stock Products ({{ $lowStockCount }})</div>
                                    @foreach ($criticalItems as $item)
                                        <div class="notif-item">
                                            <div class="notif-item-title">{{ $item['name'] }}</div>
                                            <div class="notif-item-sub">Stock: {{ $item['stock'] }} / Threshold: {{ $item['threshold'] }}</div>
                                        </div>
                                    @endforeach
                                    <a href="{{ route('inventory.index') }}" class="notif-link">មើលទាំងអស់ →</a>
                                </div>
                            @endif

                            @if (!auth()->user()->isStockKeeper() && ($dueSoonCount ?? 0) > 0)
                                <div class="notif-section">
                                    <div class="notif-section-title">⏰ Customers ជិតដល់ថ្ងៃសង ({{ $dueSoonCount }})</div>
                                    @foreach ($dueSoon as $d)
                                        <div class="notif-item">
                                            <div class="notif-item-title">{{ $d['customer'] }} — ${{ number_format($d['credit'], 2) }}</div>
                                            <div class="notif-item-sub">{{ $d['days_left'] == 0 ? 'ថ្ងៃនេះ!' : 'នៅ ' . $d['days_left'] . ' ថ្ងៃ' }}</div>
                                        </div>
                                    @endforeach
                                    <a href="{{ route('customers.index') }}" class="notif-link">មើលទាំងអស់ →</a>
                                </div>
                            @endif

                            @if (($lowStockCount ?? 0) == 0 && (auth()->user()->isStockKeeper() || ($dueSoonCount ?? 0) == 0))
                                <div class="notif-empty">មិនមានការជូនដំណឹងថ្មីទេ</div>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="profile">
                        <div class="profile-info">
                            <div class="profile-name">{{ $userName }}</div>
                            <div class="profile-role">{{ $userRole }}</div>
                        </div>
                        <div class="avatar">
                            @if (auth()->user()->avatar)
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ $userName }}">
                            @endif
                        </div>
                    </a>
                </div>
            </header>

            {{-- Debt due-soon alert (guarded so page works even if controller not updated) --}}
            @if (!auth()->user()->isStockKeeper() && !empty($dueSoon ?? []) && ($dueSoonCount ?? 0) > 0)
                <div class="alert-banner">
                    <div class="alert-icon">⏰</div>
                    <div class="alert-content">
                        <div class="alert-title">មានអតិថិជន {{ $dueSoonCount }} នាក់ ជិតដល់ថ្ងៃសងបំណុល (ក្នុង ៧ ថ្ងៃ)</div>
                        <div class="alert-list">
                            @foreach (array_slice($dueSoon, 0, 3) as $d)
                                <span class="alert-item">
                                    {{ $d['customer'] }} — ${{ number_format($d['credit'], 2) }}
                                    ({{ $d['days_left'] == 0 ? 'ថ្ងៃនេះ!' : 'នៅ ' . $d['days_left'] . ' ថ្ងៃ' }})
                                </span>
                            @endforeach
                        </div>
                    </div>
                    <a href="{{ route('customers.index') }}" class="alert-action">មើលទាំងអស់ →</a>
                </div>
            @endif

            <section class="stats">
                <div class="stat-card">
                    <div class="stat-label">ផលិតផលសរុប</div>
                    <div class="stat-row">
                        <div class="stat-value">{{ number_format($totalProducts) }}</div>
                        <span class="badge up">↑ 12%</span>
                    </div>
                </div>
                @unless (auth()->user()->isStockKeeper())
                <div class="stat-card">
                    <div class="stat-label">ការលក់ប្រចាំខែ</div>
                    <div class="stat-row">
                        <div class="stat-value">{{ number_format($monthlySales) }}</div>
                        <span class="badge up">↑ 8.4%</span>
                    </div>
                </div>
                @endunless
                <div class="stat-card alert-card">
                    <div class="stat-label">ជូនដំណឹងស្តុកទាប</div>
                    <div class="stat-row">
                        <div class="stat-value">{{ $lowStockCount }} <span class="stat-unit">ទំនិញ</span></div>
                        <span class="badge warn">ត្រូវការសកម្មភាព</span>
                    </div>
                </div>
                @unless (auth()->user()->isStockKeeper())
                <div class="stat-card">
                    <div class="stat-label">ចំណូល (USD)</div>
                    <div class="stat-row">
                        <div class="stat-value">${{ $revenue }}</div>
                        <span class="badge up">↑ 14.2%</span>
                    </div>
                </div>
                @endunless
            </section>

            <section class="charts">
                <div class="panel chart-panel">
                    <div class="panel-head">
                        <div>
                            <h2 class="panel-title">និន្នាការចេញស្តុក</h2>
                            <p class="panel-sub">ការលក់ និងការចែកចាយប្រចាំសប្តាហ៍គ្រប់ទីតាំង</p>
                        </div>
                        <div class="toggle">
                            <button class="toggle-btn active" data-period="weekly">ប្រចាំសប្តាហ៍</button>
                            <button class="toggle-btn" data-period="monthly">ប្រចាំខែ</button>
                        </div>
                    </div>
                    <div class="chart-box">
                        <canvas id="outflowChart"></canvas>
                    </div>
                </div>

                <div class="panel">
                    <h2 class="panel-title">ការបែងចែកស្តុក</h2>
                    <p class="panel-sub">ការចែកចាយតាមប្រភេទសម្ភារៈ</p>
                    <div class="donut-wrap">
                        <canvas id="allocationChart"></canvas>
                    </div>
                    <ul class="legend">
                        @php
                            $stockTotal = array_sum($stockAllocation['data']);
                            $legendColors = ['#f97316', '#1e3a5f', '#10b981', '#475569', '#a855f7', '#0ea5e9'];
                        @endphp
                        @forelse ($stockAllocation['labels'] as $i => $label)
                            <li><span class="dot" style="background:{{ $legendColors[$i % count($legendColors)] }}"></span>
                                {{ $label }}
                                <b>{{ $stockTotal > 0 ? round($stockAllocation['data'][$i] / $stockTotal * 100) : 0 }}%</b>
                            </li>
                        @empty
                            <li><span class="dot" style="background:#475569"></span> គ្មានទិន្នន័យស្តុក</li>
                        @endforelse
                    </ul>
                </div>
            </section>

            <section class="bottom">
                <div class="panel">
                    <div class="panel-head">
                        <h2 class="panel-title">ការជូនដំណឹងស្តុកសំខាន់</h2>
                        <a href="{{ route('inventory.index') }}" class="link">មើលស្តុកទាំងអស់</a>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ឈ្មោះទំនិញ</th>
                                <th>ប្រភេទ</th>
                                <th>ស្តុកបច្ចុប្បន្ន</th>
                                <th>កម្រិតអប្បបរមា</th>
                                <th>ស្ថានភាព</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($criticalItems as $item)
                                <tr>
                                    <td class="td-name">{{ $item['name'] }}</td>
                                    <td>{{ $item['category'] }}</td>
                                    <td class="td-name">{{ $item['stock'] }}</td>
                                    <td class="td-muted">{{ $item['threshold'] }}</td>
                                    <td>
                                        <span
                                            class="tag {{ ($item['status'] ?? '') === 'CRITICAL' ? 'tag-critical' : 'tag-warning' }}">
                                            {{ $item['status'] ?? 'WARNING' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="td-muted" style="text-align:center;padding:24px">គ្មានទិន្នន័យ
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
        window.dashboardChartData = {
            outflow: @json($outflow),
            stockAllocation: @json($stockAllocation),
        };
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="{{ asset('js/list-refresh.js') }}"></script>
</body>

</html>