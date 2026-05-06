<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Models\Review;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total');
        $totalProducts = Product::count();
        $totalServices = Service::count();
        $totalUsers = User::where('role', 'customer')->count();
        $pendingReviews = Review::where('is_approved', false)->count();
        $recentOrders = Order::with('user')->latest()->take(10)->get();
        $topProducts = Product::withCount('orderItems')->orderByDesc('order_items_count')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalOrders', 'pendingOrders', 'completedOrders',
            'totalRevenue', 'totalProducts', 'totalServices',
            'totalUsers', 'pendingReviews', 'recentOrders', 'topProducts'
        ));
    }
}