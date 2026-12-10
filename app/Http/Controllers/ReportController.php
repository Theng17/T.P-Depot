<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->period ?? 'month';
        [$start, $end] = $this->getDateRange($period);

        // ===== Stats =====
        $sales = Sale::whereBetween('sale_date', [$start, $end]);
        $revenue = (clone $sales)->sum('total');
        $orders = (clone $sales)->count();
        $avgOrder = $orders > 0 ? $revenue / $orders : 0;

        // Gross margin (revenue - cost) / revenue
        $totalCost = SaleItem::whereHas('sale', fn($q) => $q->whereBetween('sale_date', [$start, $end]))
            ->sum(DB::raw('cost_price * qty'));
        $margin = $revenue > 0 ? round(($revenue - $totalCost) / $revenue * 100, 1) : 0;

        // ===== Previous-period comparison =====
        [$prevStart, $prevEnd] = $this->getPreviousRange($start, $end);
        $prevSales = Sale::whereBetween('sale_date', [$prevStart, $prevEnd]);
        $prevRevenue = (clone $prevSales)->sum('total');
        $prevOrders = (clone $prevSales)->count();
        $prevAvgOrder = $prevOrders > 0 ? $prevRevenue / $prevOrders : 0;
        $prevCost = SaleItem::whereHas('sale', fn($q) => $q->whereBetween('sale_date', [$prevStart, $prevEnd]))
            ->sum(DB::raw('cost_price * qty'));
        $prevMargin = $prevRevenue > 0 ? round(($prevRevenue - $prevCost) / $prevRevenue * 100, 1) : 0;

        $pctChange = fn($current, $previous) => $previous > 0
            ? round((($current - $previous) / $previous) * 100, 1)
            : ($current > 0 ? 100.0 : 0.0);

        $comparisonLabel = match ($period) {
            'today' => 'vs yesterday',
            'quarter' => 'vs last quarter',
            'year' => 'vs last year',
            default => 'vs last month',
        };

        // ===== Top selling products =====
        $topProducts = SaleItem::select(
            'product_id',
            DB::raw('SUM(qty) as total_qty'),
            DB::raw('SUM(subtotal) as total_revenue'),
            DB::raw('SUM(cost_price * qty) as total_cost')
        )
            ->whereHas('sale', fn($q) => $q->whereBetween('sale_date', [$start, $end]))
            ->groupBy('product_id')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->with('product.category')
            ->get()
            ->map(function ($item) {
                $margin = $item->total_revenue > 0
                    ? round(($item->total_revenue - $item->total_cost) / $item->total_revenue * 100)
                    : 0;
                return [
                    'name' => $item->product->name ?? '-',
                    'sku' => $item->product->code ?? '-',
                    'category' => $item->product->category->name ?? '-',
                    'qty' => $item->total_qty,
                    'unit' => $item->product->unit ?? '',
                    'revenue' => $item->total_revenue,
                    'margin' => $margin,
                ];
            });

        // ===== Chart: Sales & Profit trend (by day) =====
        $trendData = Sale::whereBetween('sale_date', [$start, $end])
            ->select(DB::raw('DATE(sale_date) as day'), DB::raw('SUM(total) as revenue'))
            ->groupBy('day')->orderBy('day')->get();

        $costByDay = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereBetween('sales.sale_date', [$start, $end])
            ->select(DB::raw('DATE(sales.sale_date) as day'), DB::raw('SUM(sale_items.cost_price * sale_items.qty) as cost'))
            ->groupBy('day')->pluck('cost', 'day');

        $trend = [
            'labels' => $trendData->pluck('day')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d'))->toArray(),
            'revenue' => $trendData->pluck('revenue')->map(fn($v) => round($v, 2))->toArray(),
            'profit' => $trendData->map(fn($row) => round($row->revenue - ($costByDay[$row->day] ?? 0), 2))->values()->toArray(),
        ];

        // ===== Chart: Revenue by category =====
        $catData = SaleItem::select(
            'products.category_id',
            DB::raw('SUM(sale_items.subtotal) as revenue')
        )
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereHas('sale', fn($q) => $q->whereBetween('sale_date', [$start, $end]))
            ->groupBy('products.category_id')
            ->with('product.category')
            ->get();

        $categoryChart = [
            'labels' => [],
            'values' => [],
        ];
        $catRevenue = SaleItem::join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereHas('sale', fn($q) => $q->whereBetween('sale_date', [$start, $end]))
            ->select('categories.name', DB::raw('SUM(sale_items.subtotal) as revenue'))
            ->groupBy('categories.name')->orderByDesc('revenue')->limit(5)->get();

        $categoryChart['labels'] = $catRevenue->pluck('name')->toArray();
        $categoryChart['values'] = $catRevenue->pluck('revenue')->map(fn($v) => round($v, 2))->toArray();
        $categoryChart['total'] = round($catRevenue->sum('revenue'), 2);

        return view('reports', [
            'period' => $period,
            'stats' => [
                'revenue' => $revenue,
                'revenue_change' => $pctChange($revenue, $prevRevenue),
                'margin' => $margin,
                'margin_change' => $pctChange($margin, $prevMargin),
                'orders' => $orders,
                'orders_change' => $pctChange($orders, $prevOrders),
                'avg_order' => $avgOrder,
                'avg_change' => $pctChange($avgOrder, $prevAvgOrder),
            ],
            'comparisonLabel' => $comparisonLabel,
            'topProducts' => $topProducts,
            'snapshot' => [
                'total_items' => Product::count(),
                'low_stock' => Product::whereColumn('stock_qty', '<=', 'stock_alert')->count(),
            ],
            'chartData' => [
                'trend' => $trend,
                'category' => $categoryChart,
            ],
        ]);
    }

    public function zReport(Request $request)
    {
        $date = $request->filled('date') ? \Carbon\Carbon::parse($request->date) : now();
        $start = $date->copy()->startOfDay();
        $end = $date->copy()->endOfDay();

        $user = auth()->user();
        $isCashier = $user->isCashier();
        $cashierRecord = $user->cashier;

        $salesQuery = Sale::whereBetween('sale_date', [$start, $end]);
        if ($isCashier && $cashierRecord) {
            $salesQuery->where('cashier_id', $cashierRecord->id);
        }
        $sales = (clone $salesQuery)->get();
        $saleIds = $sales->pluck('id');

        $paymentsQuery = \App\Models\Payment::where('direction', 'in')
            ->whereBetween('payment_date', [$start, $end]);
        if ($isCashier) {
            $paymentsQuery->where('user_id', $user->id);
        }
        $paymentsByMethod = (clone $paymentsQuery)
            ->select('payment_method', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as cnt'))
            ->groupBy('payment_method')->get()->keyBy('payment_method');

        $itemsSold = SaleItem::whereIn('sale_id', $saleIds)->sum('qty');

        $byCategory = SaleItem::whereIn('sale_id', $saleIds)
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select(DB::raw("COALESCE(categories.name, 'Uncategorized') as name"), DB::raw('SUM(sale_items.subtotal) as total'))
            ->groupBy('name')->orderByDesc('total')->get();

        return view('zreport', [
            'date' => $date,
            'isCashier' => $isCashier,
            'staffName' => $user->name,
            'grossSales' => $sales->sum('subtotal'),
            'discount' => $sales->sum('discount'),
            'netSales' => $sales->sum('total'),
            'creditTotal' => $sales->sum('credit'),
            'paymentsByMethod' => $paymentsByMethod,
            'itemsSold' => $itemsSold,
            'transactions' => $sales->count(),
            'payingCustomers' => $sales->pluck('customer_id')->unique()->count(),
            'byCategory' => $byCategory,
            'reportId' => 'Z-' . $date->format('Ymd') . '-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),
            'generatedAt' => now(),
        ]);
    }

    public function export(Request $request)
    {
        $period = $request->period ?? 'month';
        [$start, $end] = $this->getDateRange($period);

        $sales = Sale::whereBetween('sale_date', [$start, $end])->get();
        $saleIds = $sales->pluck('id');

        // ===== 1. Sales by Product =====
        $productBreakdown = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereIn('sale_items.sale_id', $saleIds)
            ->select(
                'sale_items.product_id',
                DB::raw('SUM(sale_items.qty) as qty'),
                DB::raw('SUM(sale_items.subtotal) as revenue'),
                DB::raw('SUM(sale_items.cost_price * sale_items.qty) as cost'),
                DB::raw('SUM(CASE WHEN sales.subtotal > 0 THEN sale_items.subtotal / sales.subtotal * sales.discount ELSE 0 END) as item_discount')
            )
            ->groupBy('sale_items.product_id')
            ->with('product')
            ->get()
            ->map(fn($row) => [
                'name' => $row->product->name ?? '-',
                'unit' => $row->product->unit ?? '-',
                'qty' => $row->qty,
                'sell_price' => $row->qty > 0 ? $row->revenue / $row->qty : 0,
                'revenue' => $row->revenue,
                'discount' => $row->item_discount,
                'cost' => $row->cost,
                'profit' => $row->revenue - $row->cost,
            ])
            ->sortByDesc('revenue')
            ->values();

        // ===== 2. Sales by Payment Method =====
        $methodLabels = ['cash' => 'Cash', 'bank' => 'Transfer / KHQR', 'credit' => 'Credit'];
        $totalRevenue = $sales->sum('total');
        $methodBreakdown = $sales->groupBy('payment_method')->map(function ($rows, $method) use ($totalRevenue, $methodLabels) {
            $amount = $rows->sum('total');
            return [
                'label' => $methodLabels[$method] ?? ucfirst($method),
                'invoices' => $rows->count(),
                'amount' => $amount,
                'share' => $totalRevenue > 0 ? round($amount / $totalRevenue * 100, 2) : 0,
            ];
        })->values();

        $periodLabels = ['today' => 'Daily', 'month' => 'Monthly', 'quarter' => 'Quarterly', 'year' => 'Yearly'];

        return view('reports_pdf', [
            'period' => $period,
            'periodLabel' => $periodLabels[$period] ?? ucfirst($period),
            'start' => $start,
            'end' => $end,
            'productBreakdown' => $productBreakdown,
            'methodBreakdown' => $methodBreakdown,
            'totals' => [
                'qty' => $productBreakdown->sum('qty'),
                'revenue' => $productBreakdown->sum('revenue'),
                'cost' => $productBreakdown->sum('cost'),
                'profit' => $productBreakdown->sum('profit'),
                'invoices' => $methodBreakdown->sum('invoices'),
                'amount' => $methodBreakdown->sum('amount'),
                'discount' => $sales->sum('discount'),
                'margin' => $productBreakdown->sum('revenue') > 0
                    ? round($productBreakdown->sum('profit') / $productBreakdown->sum('revenue') * 100, 2)
                    : 0,
            ],
            'generatedAt' => now(),
            'generatedBy' => auth()->user()->name,
        ]);
    }

    private function getPreviousRange($start, $end)
    {
        $lengthSeconds = $start->diffInSeconds($end);
        $prevEnd = (clone $start)->subSecond();
        $prevStart = (clone $prevEnd)->subSeconds($lengthSeconds);
        return [$prevStart, $prevEnd];
    }

    private function getDateRange($period)
    {
        return match ($period) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'quarter' => [now()->subMonths(3)->startOfDay(), now()->endOfDay()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            default => [now()->startOfMonth(), now()->endOfMonth()],  // month
        };
    }
}