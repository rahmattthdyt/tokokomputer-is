<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();

        $todaySalesQuery = Sale::whereDate('tanggal', $today)->where('status', '!=', 'dibatalkan');
        $monthSalesQuery = Sale::whereDate('tanggal', '>=', $monthStart)->where('status', '!=', 'dibatalkan');

        $todayRevenue = (float) $todaySalesQuery->sum('total');
        $todayTransactions = (int) $todaySalesQuery->count();
        $monthRevenue = (float) $monthSalesQuery->sum('total');
        $monthTransactions = (int) $monthSalesQuery->count();

        $monthPurchases = (float) Purchase::whereDate('tanggal', '>=', $monthStart)->sum('total');

        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalStockUnits = (int) Product::sum('stok');
        $inventoryValuation = (float) Product::selectRaw('COALESCE(SUM(stok * harga_beli), 0) as val')->value('val');

        $lowStockProducts = Product::with('category')
            ->lowStock()
            ->orderByRaw('(stok - stok_minimum) asc')
            ->limit(8)
            ->get();

        $lowStockCount = Product::lowStock()->count();

        $days = collect(range(13, 0))->map(fn (int $offset) => Carbon::today()->subDays($offset));
        $startDate = $days->first()->toDateString();

        $salesByDay = Sale::selectRaw('DATE(tanggal) as day, SUM(total) as total')
            ->whereDate('tanggal', '>=', $startDate)
            ->where('status', '!=', 'dibatalkan')
            ->groupBy('day')
            ->pluck('total', 'day');

        $purchasesByDay = Purchase::selectRaw('DATE(tanggal) as day, SUM(total) as total')
            ->whereDate('tanggal', '>=', $startDate)
            ->groupBy('day')
            ->pluck('total', 'day');

        $chartSeries = $days->map(function (Carbon $day) use ($salesByDay, $purchasesByDay) {
            $key = $day->toDateString();

            return [
                'label' => $day->format('d M'),
                'sales' => (float) ($salesByDay[$key] ?? 0),
                'purchases' => (float) ($purchasesByDay[$key] ?? 0),
            ];
        })->values();

        $chartMax = max(1, (float) $chartSeries->max(fn ($row) => max($row['sales'], $row['purchases'])));

        $recentSales = Sale::with(['customer', 'user'])
            ->latest('tanggal')
            ->latest('id')
            ->limit(6)
            ->get();

        $recentPurchases = Purchase::with(['supplier', 'user'])
            ->latest('tanggal')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'todayRevenue',
            'todayTransactions',
            'monthRevenue',
            'monthTransactions',
            'monthPurchases',
            'totalProducts',
            'totalCategories',
            'totalStockUnits',
            'inventoryValuation',
            'lowStockProducts',
            'lowStockCount',
            'chartSeries',
            'chartMax',
            'recentSales',
            'recentPurchases'
        ));
    }
}
