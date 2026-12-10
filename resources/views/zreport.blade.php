<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Z-Report — {{ $date->format('d/m/Y') }}</title>
    <link rel="stylesheet" href="{{ asset('css/zreport.css') }}">
</head>

<body>
    <div class="action-bar">
        <button class="btn-back" onclick="history.back()">← Back</button>
        <form method="GET" action="{{ route('reports.z') }}" class="date-form">
            <input type="date" name="date" value="{{ $date->format('Y-m-d') }}" onchange="this.form.submit()">
        </form>
        <button class="btn-print" onclick="window.print()">🖨 Print</button>
    </div>

    <div class="receipt">
        <div class="r-center r-bold r-lg">T.P Depot</div>
        <div class="r-center">ហាងលក់សម្ភារៈសំណង់គ្រប់ប្រភេទ</div>
        <div class="r-center">Tel: 017 22 35 77</div>

        <div class="r-divider">================================</div>
        <div class="r-center r-bold r-lg">Z-REPORT</div>
        <div class="r-divider">================================</div>

        <div class="r-row"><span>Date:</span><span>{{ $date->format('d/m/Y') }}</span></div>
        <div class="r-row"><span>Time:</span><span>{{ $generatedAt->format('H:i:s') }}</span></div>
        <div class="r-row"><span>Staff:</span><span>{{ $staffName }}</span></div>
        <div class="r-row"><span>Scope:</span><span>{{ $isCashier ? 'My Shift' : 'All Staff (Store)' }}</span></div>

        <div class="r-divider">--------------------------------</div>
        <div class="r-bold">PAYMENT BREAKDOWN</div>
        <div class="r-divider">--------------------------------</div>
        @forelse ($paymentsByMethod as $method => $row)
            <div class="r-row">
                <span>{{ $method === 'bank' ? 'Bank (ABA/ACLEDA/Wing)' : ucfirst($method) }} ({{ $row->cnt }})</span>
                <span>${{ number_format($row->total, 2) }}</span>
            </div>
        @empty
            <div class="r-row"><span>No payments collected</span><span>$0.00</span></div>
        @endforelse
        <div class="r-row"><span>Customer A/R (unpaid)</span><span>${{ number_format($creditTotal, 2) }}</span></div>

        <div class="r-divider">--------------------------------</div>
        <div class="r-row"><span>Gross Sales</span><span>${{ number_format($grossSales, 2) }}</span></div>
        <div class="r-row"><span>Discount</span><span>-${{ number_format($discount, 2) }}</span></div>
        <div class="r-divider">--------------------------------</div>
        <div class="r-row r-bold r-lg"><span>TOTAL NET SALES</span><span>${{ number_format($netSales, 2) }}</span></div>

        <div class="r-divider">--------------------------------</div>
        <div class="r-bold">SALES BY CATEGORY</div>
        <div class="r-divider">--------------------------------</div>
        @forelse ($byCategory as $cat)
            <div class="r-row"><span>{{ $cat->name }}</span><span>${{ number_format($cat->total, 2) }}</span></div>
        @empty
            <div class="r-row"><span>No sales</span><span>$0.00</span></div>
        @endforelse

        <div class="r-divider">--------------------------------</div>
        <div class="r-row"><span>No. of Paying Customers</span><span>{{ $payingCustomers }}</span></div>
        <div class="r-row"><span>No. of Transactions</span><span>{{ $transactions }}</span></div>
        <div class="r-row"><span>Items Sold</span><span>{{ rtrim(rtrim(number_format($itemsSold, 2), '0'), '.') }}</span></div>

        <div class="r-divider">================================</div>
        <div class="r-center">Report ID: {{ $reportId }}</div>
        <div class="r-center">Printed: {{ $generatedAt->format('d/m/Y H:i:s') }}</div>
        <div class="r-divider">================================</div>
    </div>
</body>

</html>
