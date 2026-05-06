@extends('layouts.app')

@section('title', 'Order Success')

@section('content')

<section style="padding: 140px 0 100px;">
    <div style="max-width: 700px; margin: 0 auto; padding: 0 40px; text-align: center;">

        <div style="font-size: 80px; margin-bottom: 30px; animation: float 3s ease-in-out infinite;">🎉</div>

        <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(24px, 3vw, 40px); font-weight: 700; color: #e2e8f0; margin-bottom: 15px;">Order Placed!</h1>

        <p style="font-family: 'Rajdhani', sans-serif; font-size: 18px; color: #64748b; margin-bottom: 40px;">Thank you for your order! We'll review your payment and update your order status shortly.</p>

        <div class="bwm-card" style="padding: 30px; margin-bottom: 40px; text-align: left;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                <span style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #64748b;">Order Number</span>
                <span style="font-family: 'Orbitron', monospace; font-size: 15px; color: #00f0ff;">{{ $order->order_number }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                <span style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #64748b;">Total Amount</span>
                <span style="font-family: 'Orbitron', monospace; font-size: 15px; color: #00f0ff;">₱{{ number_format($order->total, 2) }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                <span style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #64748b;">Payment Method</span>
                <span style="font-family: 'Orbitron', monospace; font-size: 15px; color: #e2e8f0;">{{ strtoupper($order->payment_method) }}</span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #64748b;">Status</span>
                <span style="font-family: 'Orbitron', monospace; font-size: 15px; color: #7b2fff;">{{ ucfirst($order->status) }}</span>
            </div>
        </div>

        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('orders.show', $order->id) }}" class="btn-primary">View Order</a>
            <a href="{{ route('products.index') }}" class="btn-outline">Continue Shopping</a>
        </div>
    </div>
</section>

@endsection