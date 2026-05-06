@extends('layouts.app')

@section('title', 'My Cart')

@section('content')

<section style="padding: 140px 0 100px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 40px;">

        {{-- Header --}}
        <div style="margin-bottom: 40px;">
            <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(24px, 3vw, 40px); font-weight: 700; color: #e2e8f0;">My <span style="background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Cart</span></h1>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
        <div style="background: rgba(0,240,255,0.1); border: 1px solid rgba(0,240,255,0.3); border-radius: 8px; padding: 15px 20px; margin-bottom: 25px; color: #00f0ff; font-family: 'Rajdhani', sans-serif; font-size: 15px;">
            {{ session('success') }}
        </div>
        @endif

        @if($cartItems->isEmpty())
        {{-- Empty Cart --}}
        <div style="text-align: center; padding: 80px 0;">
            <div style="font-size: 80px; margin-bottom: 20px;">🛒</div>
            <h2 style="font-family: 'Orbitron', monospace; font-size: 24px; color: #e2e8f0; margin-bottom: 15px;">Your Cart is Empty</h2>
            <p style="font-family: 'Rajdhani', sans-serif; font-size: 16px; color: #64748b; margin-bottom: 30px;">Add some products or services to get started!</p>
            <a href="{{ route('products.index') }}" class="btn-primary">Browse Products</a>
        </div>
        @else

        <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px; align-items: start;">

            {{-- Cart Items --}}
            <div>
                @foreach($cartItems as $item)
                <div class="bwm-card" style="padding: 25px; margin-bottom: 20px; display: flex; gap: 20px; align-items: center;">
                    
                    {{-- Item Image --}}
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, rgba(0,240,255,0.1), rgba(123,47,255,0.1)); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 30px; flex-shrink: 0;">
                        🎨
                    </div>

                    {{-- Item Details --}}
                    <div style="flex: 1;">
                        <h3 style="font-family: 'Orbitron', monospace; font-size: 14px; color: #e2e8f0; margin-bottom: 5px;">{{ $item->name }}</h3>
                        <div style="font-family: 'Orbitron', monospace; font-size: 16px; color: #00f0ff;">₱{{ number_format($item->price, 2) }}</div>
                    </div>

                    {{-- Quantity --}}
                    <form action="{{ route('cart.update', $item->id) }}" method="POST" style="display: flex; align-items: center; gap: 10px;">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="100"
                            style="width: 60px; background: rgba(255,255,255,0.05); border: 1px solid rgba(0,240,255,0.2); border-radius: 4px; color: #e2e8f0; padding: 6px 10px; font-family: 'Rajdhani', sans-serif; font-size: 15px; text-align: center;">
                        <button type="submit" style="background: rgba(0,240,255,0.1); border: 1px solid rgba(0,240,255,0.3); color: #00f0ff; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-family: 'Rajdhani', sans-serif; font-size: 13px;">Update</button>
                    </form>

                    {{-- Subtotal --}}
                    <div style="font-family: 'Orbitron', monospace; font-size: 16px; color: #7b2fff; min-width: 100px; text-align: right;">
                        ₱{{ number_format($item->price * $item->quantity, 2) }}
                    </div>

                    {{-- Remove --}}
                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: rgba(255,50,50,0.1); border: 1px solid rgba(255,50,50,0.3); color: #ff3232; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 13px;">✕</button>
                    </form>
                </div>
                @endforeach

                {{-- Clear Cart --}}
                <form action="{{ route('cart.clear') }}" method="POST" style="margin-top: 10px;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: transparent; border: 1px solid rgba(255,50,50,0.3); color: #ff3232; padding: 8px 20px; border-radius: 4px; cursor: pointer; font-family: 'Rajdhani', sans-serif; font-size: 14px; letter-spacing: 1px;">Clear Cart</button>
                </form>
            </div>

            {{-- Order Summary --}}
            <div class="bwm-card" style="padding: 30px; position: sticky; top: 100px;">
                <h3 style="font-family: 'Orbitron', monospace; font-size: 16px; color: #e2e8f0; margin-bottom: 25px;">Order Summary</h3>
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <span style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #64748b;">Items ({{ $cartItems->count() }})</span>
                    <span style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #e2e8f0;">₱{{ number_format($total, 2) }}</span>
                </div>

                <div style="border-top: 1px solid rgba(255,255,255,0.05); padding-top: 15px; margin-bottom: 25px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="font-family: 'Orbitron', monospace; font-size: 14px; color: #e2e8f0;">Total</span>
                        <span style="font-family: 'Orbitron', monospace; font-size: 20px; color: #00f0ff;">₱{{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn-primary" style="width: 100%; text-align: center; display: block;">Proceed to Checkout</a>
                <a href="{{ route('products.index') }}" class="btn-outline" style="width: 100%; text-align: center; display: block; margin-top: 12px;">Continue Shopping</a>
            </div>
        </div>
        @endif
    </div>
</section>

@endsection