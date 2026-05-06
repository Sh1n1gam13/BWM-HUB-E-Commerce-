<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $total = $cartItems->sum(fn($item) => $item->price * $item->quantity);
        return view('checkout.index', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:gcash,paypal,cod',
            'notes' => 'nullable|string|max:500',
            'payment_receipt' => 'required_if:payment_method,gcash,paypal|file|image|max:5120',
            'payment_reference' => 'nullable|string|max:100',
        ]);

        $cartItems = Cart::where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $total = $cartItems->sum(fn($item) => $item->price * $item->quantity);

        // Handle receipt upload
        $receiptPath = null;
        if ($request->hasFile('payment_receipt')) {
            $receiptPath = $request->file('payment_receipt')->store('receipts', 'public');
        }

        // Create Order
        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => 'BWM-' . strtoupper(Str::random(8)),
            'total' => $total,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'payment_status' => 'unpaid',
            'notes' => $request->notes,
            'payment_receipt' => $receiptPath,
            'payment_reference' => $request->payment_reference,
        ]);

        // Create Order Items
        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'orderable_type' => $cartItem->cartable_type,
                'orderable_id' => $cartItem->cartable_id,
                'name' => $cartItem->name,
                'price' => $cartItem->price,
                'quantity' => $cartItem->quantity,
            ]);
        }

        // Clear Cart
        Cart::where('user_id', auth()->id())->delete();

        // Send Notification
        Notification::create([
            'user_id' => auth()->id(),
            'title' => 'Order Placed Successfully!',
            'message' => 'Your order #' . $order->order_number . ' has been placed and is being reviewed.',
            'type' => 'success',
            'link' => route('orders.show', $order->id),
        ]);

        return redirect()->route('checkout.success', $order->id)
            ->with('success', 'Order placed successfully!');
    }

    public function success($orderId)
    {
        $order = Order::where('user_id', auth()->id())->findOrFail($orderId);
        return view('checkout.success', compact('order'));
    }
}