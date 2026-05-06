@extends('layouts.app')

@section('title', 'Order Details')

@section('content')

<section style="padding: 140px 0 100px;">
    <div style="max-width: 900px; margin: 0 auto; padding: 0 40px;">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px;">
            <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(20px, 3vw, 32px); font-weight: 700; color: #e2e8f0;">Order <span style="color: #00f0ff;">{{ $order->order_number }}</span></h1>
            <a href="{{ route('orders.index') }}" class="btn-outline" style="padding: 8px 20px; font-size: 11px;">← Back to Orders</a>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
        <div style="background: rgba(0,240,255,0.1); border: 1px solid rgba(0,240,255,0.3); border-radius: 8px; padding: 15px 20px; margin-bottom: 25px; color: #00f0ff; font-family: 'Rajdhani', sans-serif; font-size: 15px;">
            {{ session('success') }}
        </div>
        @endif

        {{-- Order Status --}}
        <div class="bwm-card" style="padding: 30px; margin-bottom: 25px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 25px;">
                <div>
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 12px; color: #64748b; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px;">Order Status</div>
                    @php $statusColors = ['pending' => '#f59e0b', 'processing' => '#00f0ff', 'completed' => '#10b981', 'cancelled' => '#ff3232']; @endphp
                    <span style="font-family: 'Orbitron', monospace; font-size: 14px; color: {{ $statusColors[$order->status] ?? '#64748b' }};">{{ ucfirst($order->status) }}</span>
                </div>
                <div>
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 12px; color: #64748b; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px;">Payment Status</div>
                    <span style="font-family: 'Orbitron', monospace; font-size: 14px; color: {{ $order->payment_status === 'paid' ? '#10b981' : '#ff3232' }};">{{ ucfirst($order->payment_status) }}</span>
                </div>
                <div>
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 12px; color: #64748b; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px;">Payment Method</div>
                    <span style="font-family: 'Orbitron', monospace; font-size: 14px; color: #e2e8f0;">{{ strtoupper($order->payment_method) }}</span>
                </div>
                <div>
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 12px; color: #64748b; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px;">Date Placed</div>
                    <span style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #e2e8f0;">{{ $order->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>

        {{-- Order Items --}}
        <div class="bwm-card" style="padding: 30px; margin-bottom: 25px;">
            <h3 style="font-family: 'Orbitron', monospace; font-size: 16px; color: #e2e8f0; margin-bottom: 25px;">Order Items</h3>
            @foreach($order->items as $item)
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                <div>
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 16px; color: #e2e8f0;">{{ $item->name }}</div>
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #64748b;">Qty: {{ $item->quantity }}</div>
                </div>
                <div style="font-family: 'Orbitron', monospace; font-size: 15px; color: #00f0ff;">₱{{ number_format($item->price * $item->quantity, 2) }}</div>
            </div>
            @endforeach
            <div style="display: flex; justify-content: space-between; padding-top: 20px;">
                <span style="font-family: 'Orbitron', monospace; font-size: 16px; color: #e2e8f0;">Total</span>
                <span style="font-family: 'Orbitron', monospace; font-size: 22px; color: #00f0ff;">₱{{ number_format($order->total, 2) }}</span>
            </div>
        </div>

        {{-- Receipt --}}
        @if($order->payment_receipt)
        <div class="bwm-card" style="padding: 30px; margin-bottom: 25px;">
            <h3 style="font-family: 'Orbitron', monospace; font-size: 16px; color: #e2e8f0; margin-bottom: 20px;">Payment Receipt</h3>
            <img src="{{ asset('storage/' . $order->payment_receipt) }}" alt="Receipt" style="max-width: 100%; border-radius: 8px; border: 1px solid rgba(0,240,255,0.2);">
        </div>
        @endif

        {{-- Cancel Order --}}
        @if($order->status === 'pending')
        <form action="{{ route('orders.cancel', $order->id) }}" method="POST">
            @csrf
            <button type="submit" style="background: transparent; border: 1px solid rgba(255,50,50,0.3); color: #ff3232; padding: 10px 25px; border-radius: 4px; cursor: pointer; font-family: 'Rajdhani', sans-serif; font-size: 15px; letter-spacing: 1px;"
                onclick="return confirm('Are you sure you want to cancel this order?')">
                Cancel Order
            </button>
        </form>
        @endif

    </div>
</section>

@endsection