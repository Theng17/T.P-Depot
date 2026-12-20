<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $customer->name }} — Statement — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/customers.css') }}">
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

        {{-- Main --}}
        <main class="main">
            <header class="page-head">
                <div>
                    <h1 class="page-title">{{ $customer->name }} — Statement</h1>
                    <p class="page-sub">{{ $customer->phone ?? '-' }} · Customer since {{ $customer->created_at->format('M Y') }}</p>
                </div>
                <div style="display:flex; gap:12px; align-items:center;">
                    <button type="button" class="btn-print" onclick="window.print()">🖨 Print (A4)</button>
                    <a href="{{ route('customers.index') }}" class="back-link">← Back</a>
                </div>
            </header>

            <section class="stats">
                <div class="stat-card">
                    <div class="stat-label">TOTAL INVOICES</div>
                    <div class="stat-value">{{ $totals['count'] }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">TOTAL PURCHASED</div>
                    <div class="stat-value">${{ number_format($totals['purchased'], 2) }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">TOTAL PAID</div>
                    <div class="stat-value green">${{ number_format($totals['paid'], 2) }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">TOTAL DEBT</div>
                    <div class="stat-value orange">${{ number_format($totals['debt'], 2) }}</div>
                </div>
            </section>

            <div class="panel">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>INVOICE</th>
                            <th>TIME BUY</th>
                            <th>ITEMS</th>
                            <th>TOTAL</th>
                            <th>PAID</th>
                            <th>DEBT</th>
                            <th>TIME REPAID</th>
                            <th class="no-print">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $inv)
                            <tr class="{{ $inv['credit'] <= 0 ? 'row-paid' : '' }}">
                                <td class="strong">{{ $inv['invoice_no'] }}</td>
                                <td>{{ $inv['date'] }}</td>
                                <td class="sub">{{ $inv['items'] }}</td>
                                <td class="strong">${{ number_format($inv['total'], 2) }}</td>
                                <td class="green">${{ number_format($inv['paid'], 2) }}</td>
                                <td class="{{ $inv['credit'] > 0 ? 'orange' : '' }}">${{ number_format($inv['credit'], 2) }}</td>
                                <td class="sub">{{ $inv['repaid_at'] ?? '—' }}</td>
                                <td class="no-print">
                                    <a href="{{ route('sales.print', $inv['id']) }}" class="btn-reprint">🖨 Reprint</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="empty-row">មិនទាន់មានការទិញទេ</td></tr>
                        @endforelse
                    </tbody>
                </table>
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
</body>

</html>
