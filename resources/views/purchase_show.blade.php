<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>{{ $purchase->reference_no }} — DEPOT</title>
    <link rel="stylesheet" href="{{ asset('css/purchases.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="layout">
    @include('partials.purchase_sidebar')

    <main class="main">
        @php $isStockKeeper = auth()->user()->isStockKeeper(); @endphp
        @if (session('status')) <div class="flash">{{ session('status') }}</div> @endif
        @if (session('error')) <div class="flash flash-error">{{ session('error') }}</div> @endif
        @if ($errors->any())
            <div class="alert-error"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <header class="page-head">
            <div>
                <h1 class="page-title">
                    {{ $purchase->reference_no }}
                    <span class="badge badge-{{ $purchase->status }}">{{ strtoupper($purchase->status) }}</span>
                </h1>
                <p class="page-sub">លម្អិតការទិញចូល</p>
            </div>
            <div style="display:flex; gap:12px; align-items:center;">
                <button type="button" class="btn-print" onclick="window.print()">🖨 Print (A4)</button>
                <a href="{{ route('purchases.index') }}" class="back-link">← Back</a>
            </div>
        </header>

        {{-- ព័ត៌មានទូទៅ --}}
        <section class="info-grid">
            <div class="stat-card">
                <div class="stat-label">SUPPLIER</div>
                <div class="info-value">{{ $purchase->supplier->name ?? '-' }}</div>
                <div class="sub">{{ $purchase->supplier->phone ?? '' }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">PURCHASE DATE</div>
                <div class="info-value">{{ $purchase->purchase_date->format('d/m/Y H:i') }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">{{ ($purchase->stockKeeper->user->role ?? null) === 'stock_keeper' ? 'STOCK KEEPER' : 'CREATED BY' }}</div>
                <div class="info-value">{{ $purchase->stockKeeper->user->name ?? '-' }}</div>
                @if (($purchase->stockKeeper->user->role ?? null) && $purchase->stockKeeper->user->role !== 'stock_keeper')
                    <div class="sub">{{ ucfirst(str_replace('_', ' ', $purchase->stockKeeper->user->role)) }}</div>
                @endif
            </div>
            <div class="stat-card">
                <div class="stat-label">DUE DATE</div>
                <div class="info-value {{ $purchase->debt > 0 ? 'orange' : '' }}">
                    {{ $purchase->due_date ? $purchase->due_date->format('d/m/Y') : '—' }}
                </div>
            </div>
        </section>

        {{-- ទំនិញ --}}
        <div class="panel">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>PRODUCT</th>
                        <th>QTY</th>
                        @unless ($isStockKeeper)
                        <th>COST PRICE</th>
                        <th>SUBTOTAL</th>
                        @endunless
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchase->items as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <div class="strong">{{ $item->product->name ?? '-' }}</div>
                                <div class="sub">{{ $item->product->code ?? '' }}</div>
                            </td>
                            <td>{{ $item->qty }} {{ $item->product->unit ?? '' }}</td>
                            @unless ($isStockKeeper)
                            <td>${{ number_format($item->cost_price, 2) }}</td>
                            <td class="strong">${{ number_format($item->subtotal, 2) }}</td>
                            @endunless
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @unless ($isStockKeeper)
            <div class="summary-box">
                <div class="total-row"><span>Total</span><span>${{ number_format($purchase->total, 2) }}</span></div>
                <div class="total-row"><span>Paid</span><span class="green">${{ number_format($purchase->paid, 2) }}</span></div>
                <div class="total-row grand"><span>Debt</span><span class="orange">${{ number_format($purchase->debt, 2) }}</span></div>
            </div>
            @endunless
        </div>

        @unless ($isStockKeeper)
        <div class="two-col">
            {{-- ប្រវត្តិទូទាត់ --}}
            <div class="panel pad">
                <h2 class="panel-title">ប្រវត្តិការទូទាត់</h2>
                @if ($payments->count())
                    <table class="data-table small">
                        <thead>
                            <tr><th>DATE</th><th>REFERENCE</th><th>METHOD</th><th>AMOUNT</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $pay)
                                <tr>
                                    <td>{{ $pay->payment_date->format('d/m/Y') }}</td>
                                    <td>{{ $pay->reference_no }}</td>
                                    <td>{{ ucfirst($pay->payment_method) }}</td>
                                    <td class="strong">${{ number_format($pay->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-row">មិនទាន់មានប្រវត្តិទូទាត់ក្នុង debts</div>
                @endif
            </div>

            {{-- សងអ្នកផ្គត់ផ្គង់ --}}
            @if ($debt && $debt->remaining_amount > 0)
                <div class="panel pad repay-box">
                    <h2 class="panel-title">សងអ្នកផ្គត់ផ្គង់</h2>
                    <p class="sub">នៅជំពាក់៖ <b class="orange">${{ number_format($debt->remaining_amount, 2) }}</b></p>
                    <form method="POST" action="{{ route('purchases.repay', $purchase) }}" class="repay-form">
                        @csrf
                        <div class="form-group">
                            <label>ចំនួនសង ($)</label>
                            <input type="text" inputmode="decimal" data-numeric name="amount" id="repayAmount" required>
                        </div>
                        <button type="button" class="quick-btn" id="repayFullBtn" data-amount="{{ $debt->remaining_amount }}">សងពេញ</button>
                        <div class="form-group">
                            <label>វិធីបង់ប្រាក់</label>
                            <select name="payment_method">
                                <option value="cash">Cash</option>
                                <option value="bank">Bank (ABA / ACLEDA / Wing)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-save">បញ្ជាក់ការសង</button>
                    </form>
                </div>
            @endif
        </div>
        @endunless

        @if ($purchase->note)
            <div class="panel pad note-box">
                <div class="stat-label">NOTE</div>
                <p>{{ $purchase->note }}</p>
            </div>
        @endif
    </main>
</div>
<script src="{{ asset('js/numeric-input.js') }}"></script>
<script src="{{ asset('js/purchases.js') }}"></script>
</body>
</html>