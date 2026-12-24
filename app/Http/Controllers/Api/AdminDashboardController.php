<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();

        $pendingOrders = Order::where(
            'status',
            'pending'
        )->count();

        $totalCustomers = User::where(
            'role',
            'customer'
        )->count();

        $totalProducts = Product::count();

        $totalRevenue = Order::where(
            'status',
            'delivered'
        )->where(
            'payment_status',
            'paid'
        )->sum('total');

        return response()->json([
            'success' => true,
            'data' => [
                'total_orders' => $totalOrders,
                'pending_orders' => $pendingOrders,
                'total_customers' => $totalCustomers,
                'total_products' => $totalProducts,
                'total_revenue' => $totalRevenue,
            ],
        ]);
    }
}
