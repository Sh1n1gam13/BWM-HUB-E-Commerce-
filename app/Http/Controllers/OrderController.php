<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Notification;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->with('items')
            ->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function cancel($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->findOrFail($id);

        $order->update(['status' => 'cancelled']);

        Notification::create([
            'user_id' => auth()->id(),
            'title' => 'Order Cancelled',
            'message' => 'Your order #' . $order->order_number . ' has been cancelled.',
            'type' => 'warning',
            'link' => route('orders.show', $order->id),
        ]);

        return back()->with('success', 'Order cancelled successfully!');
    }
}