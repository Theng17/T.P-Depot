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
        <button class="btn-back" onclick="history.back()">← ត្រឡប់ក្រោយ</button>
        <form method="GET" action="{{ route('reports.z') }}" class="date-form">
            <input type="date" name="date" value="{{ $date->format('Y-m-d') }}" onchange="this.form.submit()">
        </form>
        <button class="btn-print" onclick="window.print()">🖨 បោះពុម្ព</button>
    </div>

    <div class="receipt">
        <div class="r-center r-bold r-lg">T.P Depot</div>
        <div class="r-center">ហាងលក់សម្ភារៈសំណង់គ្រប់ប្រភេទ</div>
        <div class="r-center">ទូរស័ព្ទ៖ 017 22 35 77</div>

        <div class="r-divider">================================</div>
        <div class="r-center r-bold r-lg">របាយការណ៍ Z</div>
        <div class="r-divider">================================</div>

        <div class="r-row"><span>កាលបរិច្ឆេទ៖</span><span>{{ $date->format('d/m/Y') }}</span></div>
        <div class="r-row"><span>ម៉ោង៖</span><span>{{ $generatedAt->format('H:i:s') }}</span></div>
        <div class="r-row"><span>បុគ្គលិក៖</span><span>{{ $staffName }}</span></div>
        <div class="r-row"><span>វិសាលភាព៖</span><span>{{ $isCashier ? 'My Shift' : 'All Staff (Store)' }}</span></div>

        <div class="r-divider">--------------------------------</div>
        <div class="r-bold">ការបែងចែកការបង់ប្រាក់</div>
        <div class="r-divider">--------------------------------</div>
        @forelse ($paymentsByMethod as $method => $row)
            <div class="r-row">
                <span>{{ $method === 'bank' ? 'Bank (ABA/ACLEDA/Wing)' : ucfirst($method) }} ({{ $row->cnt }})</span>
                <span>${{ number_format($row->total, 2) }}</span>
            </div>
        @empty
            <div class="r-row"><span>មិនមានការប្រមូលប្រាក់</span><span>$0.00</span></div>
        @endforelse
        <div class="r-row"><span>អតិថិជនជំពាក់ (មិនទាន់បង់)</span><span>${{ number_format($creditTotal, 2) }}</span></div>

        <div class="r-divider">--------------------------------</div>
        <div class="r-row"><span>ការលក់សរុបដុល</span><span>${{ number_format($grossSales, 2) }}</span></div>
        <div class="r-row"><span>បញ្ចុះតម្លៃ</span><span>-${{ number_format($discount, 2) }}</span></div>
        <div class="r-divider">--------------------------------</div>
        <div class="r-row r-bold r-lg"><span>ការលក់សុទ្ធសរុប</span><span>${{ number_format($netSales, 2) }}</span></div>

        <div class="r-divider">--------------------------------</div>
        <div class="r-bold">ការលក់តាមប្រភេទ</div>
        <div class="r-divider">--------------------------------</div>
        @forelse ($byCategory as $cat)
            <div class="r-row"><span>{{ $cat->name }}</span><span>${{ number_format($cat->total, 2) }}</span></div>
        @empty
            <div class="r-row"><span>គ្មានការលក់</span><span>$0.00</span></div>
        @endforelse

        <div class="r-divider">--------------------------------</div>
        <div class="r-row"><span>ចំនួនអតិថិជនបង់ប្រាក់</span><span>{{ $payingCustomers }}</span></div>
        <div class="r-row"><span>ចំនួនប្រតិបត្តិការ</span><span>{{ $transactions }}</span></div>
        <div class="r-row"><span>ទំនិញដែលបានលក់</span><span>{{ rtrim(rtrim(number_format($itemsSold, 2), '0'), '.') }}</span></div>

        <div class="r-divider">================================</div>
        <div class="r-center">Report ID: {{ $reportId }}</div>
        <div class="r-center">Printed: {{ $generatedAt->format('d/m/Y H:i:s') }}</div>
        <div class="r-divider">================================</div>
    </div>
</body>

</html>
