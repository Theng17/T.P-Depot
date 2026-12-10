<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <title>Sales Report — {{ $periodLabel }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Noto Sans Khmer', Arial, sans-serif;
            padding: 30px 36px;
            color: #1f2937;
            font-size: 13px;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .btn-back {
            background: #6b7280;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-print {
            background: #f97316;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .report-header {
            text-align: center;
            margin-bottom: 18px;
        }
        .report-header h1 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .report-header h2 {
            font-size: 15px;
            font-weight: 700;
            color: #2f6fa8;
            margin-top: 8px;
            letter-spacing: 1px;
        }
        .report-header .sub {
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }

        .meta-table {
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .meta-table td {
            border: 1px solid #d1d5db;
            font-size: 12px;
            padding: 8px 10px;
        }
        .meta-table td.label {
            background: #f3f4f6;
            font-weight: 700;
            width: 16%;
        }
        .meta-table td.value {
            width: 34%;
        }

        .summary-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .summary-grid th {
            background: #2f6fa8;
            color: #fff;
            font-size: 12px;
            text-align: center;
            padding: 8px;
        }
        .summary-grid td {
            border: 1px solid #d1d5db;
            text-align: center;
            padding: 14px 8px;
            font-size: 18px;
            font-weight: 800;
        }
        .summary-grid td.positive {
            color: #16a34a;
        }
        .summary-grid td.negative {
            color: #dc2626;
        }
        .summary-grid td.neutral {
            color: #f97316;
        }

        h2.section-title {
            font-size: 14px;
            font-weight: 700;
            margin: 24px 0 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            font-size: 12px;
            text-align: left;
        }
        th {
            background: #2f6fa8;
            color: #fff;
            font-weight: 700;
        }
        td.num, th.num {
            text-align: right;
        }
        tr.total-row td {
            font-weight: 700;
            background: #f3f4f6;
        }

        .sign-table th {
            background: #e5e7eb;
            color: #1f2937;
            text-align: center;
        }
        .sign-table td {
            text-align: center;
            height: 70px;
            vertical-align: bottom;
            border: none;
            border-bottom: 1px solid #1f2937;
            font-size: 12px;
            padding-bottom: 20px;
        }
        .sign-table .meta-line td {
            border-bottom: none;
            height: auto;
            padding: 6px 10px 2px;
            text-align: left;
            vertical-align: top;
        }

        @page {
            margin: 0;
        }
        @media print {
            .action-bar {
                display: none;
            }
            body {
                padding: 16mm 14mm;
            }
        }
    </style>
</head>

<body>
    <div class="action-bar">
        <button class="btn-back" onclick="history.back()">← Back</button>
        <button class="btn-print" onclick="window.print()">🖨 Print / Save as PDF</button>
    </div>

    <div class="report-header">
        <h1>T.P DEPOT CONSTRUCTION</h1>
        <h2>{{ strtoupper($periodLabel) }} SALES REPORT</h2>
        <div class="sub">
            @if ($period === 'today')
                Reporting date: {{ $start->format('d F Y') }}
            @else
                Reporting period: {{ $start->format('d F Y') }} – {{ $end->format('d F Y') }}
            @endif
        </div>
    </div>

    <table class="meta-table">
        <tr>
            <td class="label">Report period</td>
            <td class="value">{{ $start->format('d M Y H:i') }} – {{ $end->format('H:i') }}</td>
            <td class="label">Currency</td>
            <td class="value">USD</td>
        </tr>
        <tr>
            <td class="label">Prepared for</td>
            <td class="value">Management</td>
            <td class="label">Report status</td>
            <td class="value">Official</td>
        </tr>
    </table>

    <h2 class="section-title">1. Financial Summary</h2>
    <table class="summary-grid">
        <thead>
            <tr>
                <th>Total Revenue</th>
                <th>Total Discount</th>
                <th>Total Cost</th>
                <th>Gross Profit</th>
                <th>Profit Margin</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="positive">${{ number_format($totals['revenue'], 2) }}</td>
                <td class="neutral">${{ number_format($totals['discount'], 2) }}</td>
                <td class="positive">${{ number_format($totals['cost'], 2) }}</td>
                <td class="{{ $totals['profit'] >= 0 ? 'positive' : 'negative' }}">${{ number_format($totals['profit'], 2) }}</td>
                <td class="{{ $totals['margin'] >= 0 ? 'positive' : 'negative' }}">{{ number_format($totals['margin'], 2) }}%</td>
            </tr>
        </tbody>
    </table>

    <h2 class="section-title">2. Sales by Product</h2>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th class="num">Qty</th>
                <th>Unit</th>
                <th class="num">Sell Price</th>
                <th class="num">Total Amount</th>
                <th class="num">Discount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($productBreakdown as $p)
                <tr>
                    <td>{{ $p['name'] }}</td>
                    <td class="num">{{ rtrim(rtrim(number_format($p['qty'], 2), '0'), '.') }}</td>
                    <td>{{ $p['unit'] }}</td>
                    <td class="num">${{ number_format($p['sell_price'], 2) }}</td>
                    <td class="num">${{ number_format($p['revenue'], 2) }}</td>
                    <td class="num">${{ number_format($p['discount'], 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center">No sales in this period</td>
                </tr>
            @endforelse
            @if ($productBreakdown->isNotEmpty())
                <tr class="total-row">
                    <td>TOTAL</td>
                    <td class="num">—</td>
                    <td>—</td>
                    <td class="num">—</td>
                    <td class="num">${{ number_format($totals['revenue'], 2) }}</td>
                    <td class="num">${{ number_format($totals['discount'], 2) }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <h2 class="section-title">3. Sales by Payment Method</h2>
    <table>
        <thead>
            <tr>
                <th>Payment method</th>
                <th class="num">Invoices</th>
                <th class="num">Amount</th>
                <th class="num">Share of revenue</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($methodBreakdown as $m)
                <tr>
                    <td>{{ $m['label'] }}</td>
                    <td class="num">{{ $m['invoices'] }}</td>
                    <td class="num">${{ number_format($m['amount'], 2) }}</td>
                    <td class="num">{{ number_format($m['share'], 2) }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center">No sales in this period</td>
                </tr>
            @endforelse
            @if ($methodBreakdown->isNotEmpty())
                <tr class="total-row">
                    <td>Total</td>
                    <td class="num">{{ $totals['invoices'] }}</td>
                    <td class="num">${{ number_format($totals['amount'], 2) }}</td>
                    <td class="num">100.00%</td>
                </tr>
            @endif
        </tbody>
    </table>

    <table class="sign-table" style="margin-top: 30px">
        <thead>
            <tr>
                <th>Prepared by</th>
                <th>Checked by</th>
                <th>Approved by</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr class="meta-line">
                <td>Name: ________________</td>
                <td>Name: ________________</td>
                <td>Name: ________________</td>
            </tr>
            <tr class="meta-line">
                <td>Date: ________________</td>
                <td>Date: ________________</td>
                <td>Date: ________________</td>
            </tr>
        </tbody>
    </table>

    <script>window.addEventListener('load', () => setTimeout(() => window.print(), 500));</script>
</body>

</html>
