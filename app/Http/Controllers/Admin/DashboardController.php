<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();
        $chartStart = $today->copy()->subDays(6);

        $revenueByDate = Order::query()
            ->where('payment_status', 'paid')
            ->whereDate('created_at', '>=', $chartStart)
            ->selectRaw('DATE(created_at) as sales_day, SUM(total) as revenue')
            ->groupBy('sales_day')
            ->pluck('revenue', 'sales_day');

        $salesChart = collect(range(6, 0))->map(function (int $daysAgo) use ($today, $revenueByDate): array {
            $date = $today->copy()->subDays($daysAgo);
            $key = $date->toDateString();

            return [
                'label' => $date->format('D'),
                'date' => $key,
                'revenue' => (float) ($revenueByDate[$key] ?? 0),
            ];
        });

        $paidOrders = Order::query()->where('payment_status', 'paid');
        $ordersByStatus = Order::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $lowStockVariants = ProductVariant::query()
            ->with('product:id,name,image')
            ->where('stock', '<=', 5)
            ->whereHas('product', fn ($query) => $query->where('is_active', true))
            ->orderBy('stock')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'revenueToday' => (float) (clone $paidOrders)->whereDate('created_at', $today)->sum('total'),
                'revenueThisMonth' => (float) (clone $paidOrders)->whereBetween('created_at', [$monthStart, $monthEnd])->sum('total'),
                'ordersToday' => Order::query()->whereDate('created_at', $today)->count(),
                'pendingOrders' => (int) ($ordersByStatus['pending'] ?? 0),
                'activeProducts' => Product::query()->where('is_active', true)->count(),
                'customers' => User::query()->where('role', 'customer')->count(),
                'lowStock' => ProductVariant::query()
                    ->where('stock', '<=', 5)
                    ->whereHas('product', fn ($query) => $query->where('is_active', true))
                    ->count(),
            ],
            'salesChart' => $salesChart,
            'recentOrders' => Order::query()
                ->with('user:id,name,email')
                ->latest()
                ->limit(6)
                ->get(),
            'topProducts' => OrderItem::query()
                ->select('product_name', DB::raw('SUM(quantity) as quantity_sold'))
                ->groupBy('product_name')
                ->orderByDesc('quantity_sold')
                ->limit(5)
                ->get(),
            'lowStockVariants' => $lowStockVariants,
        ]);
    }
}
