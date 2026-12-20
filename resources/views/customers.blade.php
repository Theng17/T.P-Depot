<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>អតិថិជន — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/customers.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>

{{-- Repay Modal --}}
<div class="modal-overlay" id="repayModal" style="display:none">
    <div class="modal">
        <div class="modal-head">
            <h3>💵 សងបំណុល</h3>
            <button class="modal-close" onclick="closeRepay()">✕</button>
        </div>
        <div class="modal-body">
            <div class="repay-info">
                <div class="repay-row"><span>វិក្កយបត្រ</span><b id="repayInvoice"></b></div>
                <div class="repay-row"><span>នៅជំពាក់</span><b id="repayCredit" class="credit-amt"></b></div>
            </div>
            <div class="form-group">
                <label>ចំនួនសង ($)</label>
                <input type="text" inputmode="decimal" data-numeric id="repayInput" placeholder="0.00">
            </div>
            <button class="btn-full" onclick="setRepayFull()">សងពេញ</button>
        </div>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeRepay()">បោះបង់</button>
            <button class="btn-save" onclick="confirmRepay()">បញ្ជាក់ការសង</button>
        </div>
    </div>
</div>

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

        {{-- Main --}}
        <main class="main">

            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            {{-- Top search bar --}}
            <header class="topbar">
                <form method="GET" action="{{ route('customers.index') }}" class="search">
                    <span class="search-ic">🔍</span>
                    <input type="text" name="search" value="{{ $searchTerm }}"
                        placeholder="ស្វែងរកអតិថិជន គម្រោង...">
                </form>
                <a href="{{ route('profile.edit') }}" class="user-box">
                    <div class="user-info">
                        <div class="user-name">{{ auth()->user()->name ?? 'User' }}</div>
                        <div class="user-role">{{ strtoupper(auth()->user()->role ?? '') }}</div>
                    </div>
                    <div class="avatar">
                        @if (auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="avatar">
                        @endif
                    </div>
                </a>
            </header>

            <div class="content-wrap">
                {{-- Left: customer list --}}
                <div class="customers-col">
                    <div class="page-head">
                        <div>
                            <h1 class="page-title">អតិថិជន</h1>
                            <p class="page-sub">គ្រប់គ្រងទិន្នន័យអតិថិជន និងការបញ្ជាទិញ</p>
                        </div>
                        <a href="{{ route('customers.create') }}" class="add-btn">+ បន្ថែមអតិថិជន</a>
                    </div>

                    {{-- Stat cards --}}
                    <div class="stats">
                        <div class="stat-card">
                            <div class="stat-label">អតិថិជនសរុប</div>
                            <div class="stat-value">{{ number_format($stats['total']) }}</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-label">គម្រោងសកម្ម</div>
                            <div class="stat-value orange">{{ $stats['active'] }}</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-label">នៅសល់</div>
                            <div class="stat-value">${{ number_format($stats['outstanding'], 2) }}</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-label">ថ្មីក្នុងខែនេះ</div>
                            <div class="stat-value">{{ $stats['newThisMonth'] }}</div>
                        </div>
                    </div>

                    {{-- Customer table --}}
                    <div class="panel">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th class="col-name">ឈ្មោះអតិថិជន</th>
                                    <th class="col-contact">ព័ត៌មានទំនាក់ទំនង</th>
                                    <th class="col-purchases">ការទិញចូលសរុប</th>
                                    <th class="col-debt">បំណុលសរុប</th>
                                    <th class="col-actions">សកម្មភាព</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($customers as $c)
                                    <tr class="{{ $c['is_overdue'] ? 'row-frozen' : ($c['is_urgent'] ? 'row-urgent' : '') }}">
                                        <td class="col-name">
                                            <div class="cust-cell">
                                                <div class="cust-avatar">{{ $c['initials'] }}</div>
                                                <div>
                                                    <div class="cust-name">
                                                        {{ $c['name'] }}
                                                        @if ($c['is_overdue'])
                                                            <span class="frozen-badge">🔒 ទប់ស្កាត់ — ហួសកំណត់សង</span>
                                                        @elseif ($c['is_urgent'])
                                                            <span class="urgent-badge">⏰ ជិតដល់ថ្ងៃសង</span>
                                                        @endif
                                                    </div>
                                                    <div class="cust-type">{{ $c['type'] }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="col-contact">
                                            <!-- <div class="contact-email">{{ $c['email'] }}</div>   -->
                                            <div class="contact-phone">{{ $c['phone'] }}</div>
                                        </td>
                                        <td class="col-purchases purchases">
                                            ${{ number_format($c['total_purchased'], 2) }}</td>
                                        <td class="col-debt">
                                            @if ($c['has_debt'])
                                                <span class="debt-tag">បំណុល: ${{ number_format($c['total_debt'], 2) }}</span>
                                                @if ($c['nearest_due'])
                                                    <div class="due-hint {{ $c['is_overdue'] ? 'overdue' : ($c['is_urgent'] ? 'urgent' : '') }}">📅
                                                        {{ $c['nearest_due'] }}</div>
                                                @endif
                                            @else
                                                <span class="no-debt">គ្មានបំណុល</span>
                                            @endif
                                        </td>
                                        <td class="col-actions">
                                            <button class="view-history" onclick="loadHistory({{ $c['id'] }})">
                                                ✎ មើលប្រវត្តិ
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="empty-row">គ្មានអតិថិជន</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="table-footer">
                            <span class="showing">Showing {{ $total }} customers</span>
                        </div>
                    </div>
                </div>

                {{-- Right: purchase history panel --}}
                <aside class="history-panel" id="historyPanel">
    <div class="history-head">
        <h2>ប្រវត្តិការទិញ</h2>
        <button class="history-close" onclick="closeHistory()">✕</button>
    </div>
    <div class="history-body-scroll">
        <div class="history-body" id="historyBody">
            <div class="history-empty">ជ្រើសអតិថិជនដើម្បីមើលប្រវត្តិ</div>
        </div>
    </div>
</aside>
            </div>
        </main>
    </div>

    <script>
        window.CUSTOMER_CONFIG = {
            historyUrl: "{{ url('/customers') }}",
            csrf: "{{ csrf_token() }}",
        };
    </script>
    <script src="{{ asset('js/numeric-input.js') }}"></script>
    <script src="{{ asset('js/customers.js') }}"></script>
    <script src="{{ asset('js/list-refresh.js') }}"></script>
</body>

</html>