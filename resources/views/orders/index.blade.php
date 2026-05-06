@extends('layouts.app')

@section('title', 'My Orders')

@section('content')

<section style="padding: 140px 0 100px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 40px;">

        <div style="margin-bottom: 40px;">
            <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(24px, 3vw, 40px); font-weight: 700; color: #e2e8f0;">My <span style="background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Orders</span></h1>
        </div>

        @if($orders->isEmpty())
        <div style="text-align: center; padding: 80px 0;">
            <div style="font-size: 80px; margin-bottom: 20px;">📦</div>
            <h2 style="font-family: 'Orbitron', monospace; font-size: 24px; color: #e2e8f0; margin-bottom: 15px;">No Orders Yet</h2>
            <p style="font-family: 'Rajdhani', sans-serif; font-size: 16px; color: #64748b; margin-bottom: 30px;">You haven't placed any orders yet.</p>
            <a href="{{ route('products.index') }}" class="btn-primary">Start Shopping</a>
        </div>
        @else
        <div class="bwm-card" style="overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid rgba(0,240,255,0.1);">
                        <th style="font-family: 'Orbitron', monospace; font-size: 11px; color: #00f0ff; letter-spacing: 2px; padding: 20px 25px; text-align: left;">ORDER #</th>
                        <th style="font-family: 'Orbitron', monospace; font-size: 11px; color: #00f0ff; letter-spacing: 2px; padding: 20px 25px; text-align: left;">DATE</th>
                        <th style="font-family: 'Orbitron', monospace; font-size: 11px; color: #00f0ff; letter-spacing: 2px; padding: 20px 25px; text-align: left;">TOTAL</th>
                        <th style="font-family: 'Orbitron', monospace; font-size: 11px; color: #00f0ff; letter-spacing: 2px; padding: 20px 25px; text-align: left;">PAYMENT</th>
                        <th style="font-family: 'Orbitron', monospace; font-size: 11px; color: #00f0ff; letter-spacing: 2px; padding: 20px 25px; text-align: left;">STATUS</th>
                        <th style="font-family: 'Orbitron', monospace; font-size: 11px; color: #00f0ff; letter-spacing: 2px; padding: 20px 25px; text-align: left;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.03); transition: background 0.3s;" onmouseover="this.style.background='rgba(0,240,255,0.03)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 20px 25px; font-family: 'Orbitron', monospace; font-size: 13px; color: #00f0ff;">{{ $order->order_number }}</td>
                        <td style="padding: 20px 25px; font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #94a3b8;">{{ $order->created_at->format('M d, Y') }}</td>
                        <td style="padding: 20px 25px; font-family: 'Orbitron', monospace; font-size: 14px; color: #e2e8f0;">₱{{ number_format($order->total, 2) }}</td>
                        <td style="padding: 20px 25px;">
                            @php
                                $paymentColors = ['unpaid' => '#ff3232', 'paid' => '#00f0ff'];
                                $paymentColor = $paymentColors[$order->payment_status] ?? '#64748b';
                            @endphp
                            <span style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: {{ $paymentColor }}; background: {{ $paymentColor }}22; padding: 4px 12px; border-radius: 100px; border: 1px solid {{ $paymentColor }}44;">{{ ucfirst($order->payment_status) }}</span>
                        </td>
                        <td style="padding: 20px 25px;">
                            @php
                                $statusColors = ['pending' => '#f59e0b', 'processing' => '#00f0ff', 'completed' => '#10b981', 'cancelled' => '#ff3232'];
                                $statusColor = $statusColors[$order->status] ?? '#64748b';
                            @endphp
                            <span style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: {{ $statusColor }}; background: {{ $statusColor }}22; padding: 4px 12px; border-radius: 100px; border: 1px solid {{ $statusColor }}44;">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td style="padding: 20px 25px;">
                            <a href="{{ route('orders.show', $order->id) }}" class="btn-outline" style="padding: 6px 16px; font-size: 11px;">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 30px;">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</section>

@endsection