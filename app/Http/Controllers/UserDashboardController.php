<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use App\Models\Wishlist;
use App\Models\Notification;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalOrders = Order::where('user_id', $user->id)->count();
        $pendingOrders = Order::where('user_id', $user->id)->where('status', 'pending')->count();
        $completedOrders = Order::where('user_id', $user->id)->where('status', 'completed')->count();
        $totalSpent = Order::where('user_id', $user->id)->where('payment_status', 'paid')->sum('total');
        $cartCount = Cart::where('user_id', $user->id)->count();
        $wishlistCount = Wishlist::where('user_id', $user->id)->count();
        $recentOrders = Order::where('user_id', $user->id)->latest()->take(5)->get();
        $notifications = Notification::where('user_id', $user->id)->where('is_read', false)->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalOrders', 'pendingOrders', 'completedOrders',
            'totalSpent', 'cartCount', 'wishlistCount',
            'recentOrders', 'notifications'
        ));
    }
}