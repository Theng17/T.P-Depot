<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>វិក្កយបត្រ — {{ $sale->invoice_no }}</title>
    <link rel="stylesheet" href="{{ asset('css/sale_print.css') }}">
</head>

<body>
    <div class="invoice-wrap">

        {{-- Back button (មិន print) --}}
        <div class="action-bar">
            <button class="btn-back" onclick="history.back()">← ត្រឡប់ក្រោយ</button>
            <button class="btn-print" id="printBtn">🖨 បោះពុម្ព</button>
        </div>

        <div class="invoice">
            {{-- Title --}}
            <div class="inv-title">
                <h1>វិក្កយបត្រ</h1>
                <h2>វិក្កយបត្រ</h2>
            </div>

            {{-- Header: shop + invoice no --}}
            <div class="inv-header">
                <div class="shop">
                    <div class="shop-name">ទូត ភីរម្យ</div>
                    <div class="shop-desc">ហាងលក់សម្ភារៈសំណង់គ្រប់ប្រភេទ</div>
                </div>
                <div class="inv-meta">
                    <div><b>លេខ៖</b> {{ $sale->invoice_no }}</div>
                    <div><b>កាលបរិច្ឆេទ៖</b> {{ $sale->sale_date->format('d/m/Y') }}</div>
                    <div><b>ម៉ោង៖</b> {{ $sale->sale_date->format('H:i:s') }}</div>
                </div>
            </div>

            {{-- Address + Customer --}}
            <div class="inv-info">
                <div class="addr">
                    <div class="info-label">អាស័យដ្ឋាន</div>
                    <div>ផ្សារប្រឡាយ ភូមិអង្គប្ញ៉ាង</div>
                    <div>ឃុំប្រឡាយ ស្រុកសណ្ដាន់ ខេត្តកំពង់ធំ</div>
                    <div class="tel"><b>ទូរស័ព្ទ៖ 017 22 35 77</b></div>
                    <div class="tel"><b>: 097 364 2264</b></div>
                    <div class="tel"><b>: 097 364 2364</b></div>
                </div>
                <div class="cust">
                    <div class="cust-row">
                        <span class="info-label">ឈ្មោះអតិថិជន<br>អតិថិជន</span>
                        <span>: {{ $sale->customer->name ?? 'Walk-in' }}</span>
                    </div>
                    <div class="cust-row">
                        <span class="info-label">លេខទូរស័ព្ទ<br>លេខទូរស័ព្ទ</span>
                        <span>: <b>{{ $sale->customer->phone ?? '-' }}</b></span>
                    </div>
                </div>
            </div>

            {{-- Items table --}}
            <table class="inv-table">
                <thead>
                    <tr>
                        <th class="col-no">ទេ</th>
                        <th class="col-code">ឈ្មោះផលិតផល<br>ឈ្មោះផលិតផល</th>
                        <th class="col-qty">បរិមាណ<br>បរិមាណ</th>
                        <th class="col-price">តម្លៃ<br>តម្លៃ</th>
                        <th class="col-total">សរុប<br>សរុប</th>
                        <th class="col-remark">សម្គាល់<br>កំណត់សម្គាល់</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sale->items as $index => $item)
                        <tr>
                            <td class="center">{{ $index + 1 }}</td>
                            <td class="center">{{ $item->product->name ?? '-' }}</td>
                            <td class="center">{{ $item->qty }}{{ $item->product->unit ?? 'pcs' }}</td>
                            <td class="center">${{ rtrim(rtrim(number_format($item->price, 2), '0'), '.') }}</td>
                            <td class="center">${{ rtrim(rtrim(number_format($item->subtotal, 2), '0'), '.') }}</td>
                            <td class="center"></td>
                        </tr>
                    @endforeach

                    {{-- Deposit Received (បានបង់) --}}
                    <tr class="row-highlight">
                        <td colspan="4" class="label-cell">
                            ទូទាត់មុន<br>ប្រាក់កក់ដែលបានទទួល
                        </td>
                        <td colspan="2" class="center">${{ rtrim(rtrim(number_format($sale->paid, 2), '0'), '.') }}</td>
                    </tr>
                    {{-- Total --}}
                    <tr class="row-highlight">
                        <td colspan="4" class="label-cell">
                            សរុប<br>សរុប
                        </td>
                        <td colspan="2" class="center">${{ rtrim(rtrim(number_format($sale->total, 2), '0'), '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>

            {{-- Signatures --}}
            <div class="inv-sign">
                <div class="sign-box">
                    <div class="sign-line"></div>
                    <div>អតិថិជន</div>
                    <div><b>អតិថិជន</b></div>
                </div>
                <div class="sign-box">
                    <div class="sign-line"></div>
                    <div>អ្នកលក់</div>
                    <div><b>អ្នកលក់</b></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.PRINT_CONFIG = {
            autoPrint: {{ request('auto') ? 'true' : 'false' }},
        };
    </script>
    <script src="{{ asset('js/sale_print.js') }}"></script>
</body>

</html>