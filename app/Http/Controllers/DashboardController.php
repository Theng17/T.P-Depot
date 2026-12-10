<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== Critical inventory =====
        $criticalItems = [];
        if (Schema::hasTable('products')) {
            $criticalItems = Product::with('category')
                ->whereColumn('stock_qty', '<=', 'stock_alert')
                ->limit(4)->get()
                ->map(fn($p) => [
                    'name'      => $p->name,
                    'category'  => $p->category->name ?? '-',
                    'stock'     => $p->stock_qty . ' ' . $p->unit,
                    'threshold' => $p->stock_alert . ' ' . $p->unit,
                ])->toArray();
        }

        // ===== Stats =====
        $totalProducts = Schema::hasTable('products') ? Product::count() : 0;
        $monthlySales = 0;
        $revenue = '0';
        if (Schema::hasTable('sales')) {
            $monthlySales = Sale::whereMonth('sale_date', now()->month)->count();
            $revenue = number_format(Sale::sum('total') / 1000, 1) . 'K';
        }
        $lowStockCount = Schema::hasTable('products')
            ? Product::whereColumn('stock_qty', '<=', 'stock_alert')->count()
            : 0;

        // ===== ⭐ Customers ជិតដល់ថ្ងៃសង (បន្ថែមផ្នែកនេះ) =====
        $dueSoon = [];
        if (Schema::hasTable('sales')) {
            $dueSoon = Sale::with('customer')
                ->where('credit', '>', 0)
                ->whereNotNull('due_date')
                ->whereBetween('due_date', [now()->startOfDay(), now()->addDays(7)->endOfDay()])
                ->orderBy('due_date')
                ->get()
                ->map(fn($s) => [
                    'customer'  => $s->customer->name ?? 'Unknown',
                    'invoice'   => $s->invoice_no,
                    'credit'    => $s->credit,
                    'due_date'  => $s->due_date->format('d/m/Y'),
                    'days_left' => (int) now()->startOfDay()->diffInDays($s->due_date->startOfDay(), false),
                ])->toArray();
        }

        // ===== Inventory outflow trend (qty sold) =====
        $weeklyLabels = [];
        $weeklyData = [];
        $weekStart = now()->startOfWeek();
        for ($i = 0; $i < 7; $i++) {
            $day = (clone $weekStart)->addDays($i);
            $weeklyLabels[] = $day->format('D');
            $weeklyData[] = Schema::hasTable('sale_items')
                ? round(SaleItem::whereHas('sale', fn($q) => $q->whereDate('sale_date', $day))->sum('qty'), 2)
                : 0;
        }

        $monthlyLabels = [];
        $monthlyData = [];
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $weekCursor = (clone $monthStart)->startOfWeek();
        $weekNum = 1;
        while ($weekCursor->lte($monthEnd)) {
            $wStart = $weekCursor->lt($monthStart) ? (clone $monthStart) : (clone $weekCursor);
            $weekEnd = (clone $weekCursor)->endOfWeek();
            $wEnd = $weekEnd->gt($monthEnd) ? (clone $monthEnd) : $weekEnd;
            $monthlyLabels[] = 'W' . $weekNum;
            $monthlyData[] = Schema::hasTable('sale_items')
                ? round(SaleItem::whereHas('sale', fn($q) => $q->whereBetween('sale_date', [$wStart->copy()->startOfDay(), $wEnd->copy()->endOfDay()]))->sum('qty'), 2)
                : 0;
            $weekCursor->addWeek();
            $weekNum++;
        }

        // ===== Stock allocation by category (current stock) =====
        $stockLabels = [];
        $stockData = [];
        if (Schema::hasTable('products')) {
            $catStock = Product::select('category_id', DB::raw('SUM(stock_qty) as total_stock'))
                ->groupBy('category_id')
                ->with('category')
                ->get()
                ->sortByDesc('total_stock');
            $stockLabels = $catStock->map(fn($row) => $row->category->name ?? 'Uncategorized')->values()->toArray();
            $stockData = $catStock->pluck('total_stock')->map(fn($v) => round($v, 2))->toArray();
        }

        $hour = now()->hour;
        $greeting = match (true) {
            $hour < 12 => 'Good morning',
            $hour < 18 => 'Good afternoon',
            default    => 'Good evening',
        };

        return view('dashboard', [
            'greeting'      => $greeting,
            'userName'      => auth()->user()->name ?? 'Site Manager',
            'userRole'      => strtoupper(auth()->user()->role ?? 'USER'),
            'totalProducts' => $totalProducts,
            'monthlySales'  => $monthlySales,
            'lowStockCount' => $lowStockCount,
            'revenue'       => $revenue,
            'criticalItems' => $criticalItems,
            'dueSoon'       => $dueSoon,              // ← បន្ថែម
            'dueSoonCount'  => count($dueSoon),       // ← បន្ថែម
            'outflow'       => [
                'weekly'  => ['labels' => $weeklyLabels, 'data' => $weeklyData],
                'monthly' => ['labels' => $monthlyLabels, 'data' => $monthlyData],
            ],
            'stockAllocation' => [
                'labels' => $stockLabels,
                'data'   => $stockData,
            ],
        ]);
    }
}