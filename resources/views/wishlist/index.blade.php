@extends('layouts.app')

@section('title', 'My Wishlist')

@section('content')

<section style="padding: 140px 0 100px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 40px;">

        <div style="margin-bottom: 40px;">
            <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(24px, 3vw, 40px); font-weight: 700; color: #e2e8f0;">My <span style="background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Wishlist</span></h1>
        </div>

        @if(session('success'))
        <div style="background: rgba(0,240,255,0.1); border: 1px solid rgba(0,240,255,0.3); border-radius: 8px; padding: 15px 20px; margin-bottom: 25px; color: #00f0ff; font-family: 'Rajdhani', sans-serif; font-size: 15px;">
            {{ session('success') }}
        </div>
        @endif

        @if($wishlistItems->isEmpty())
        <div style="text-align: center; padding: 80px 0;">
            <div style="font-size: 80px; margin-bottom: 20px;">❤️</div>
            <h2 style="font-family: 'Orbitron', monospace; font-size: 24px; color: #e2e8f0; margin-bottom: 15px;">Your Wishlist is Empty</h2>
            <p style="font-family: 'Rajdhani', sans-serif; font-size: 16px; color: #64748b; margin-bottom: 30px;">Save items you love to your wishlist!</p>
            <a href="{{ route('products.index') }}" class="btn-primary">Browse Products</a>
        </div>
        @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px;">
            @foreach($wishlistItems as $item)
            @if($item->wishlistable)
            <div class="bwm-card" style="overflow: hidden;">
                <div style="height: 180px; background: linear-gradient(135deg, rgba(0,240,255,0.05), rgba(123,47,255,0.05)); display: flex; align-items: center; justify-content: center; font-size: 60px;">
                    🎨
                </div>
                <div style="padding: 25px;">
                    <h3 style="font-family: 'Orbitron', monospace; font-size: 14px; color: #e2e8f0; margin-bottom: 10px;">{{ $item->wishlistable->name }}</h3>
                    <div style="font-family: 'Orbitron', monospace; font-size: 16px; color: #00f0ff; margin-bottom: 20px;">
                        ₱{{ number_format($item->wishlistable->price ?? $item->wishlistable->starting_price, 2) }}
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <form action="{{ route('cart.add') }}" method="POST" style="flex: 1;">
                            @csrf
                            <input type="hidden" name="type" value="{{ $item->wishlistable instanceof \App\Models\Product ? 'product' : 'service' }}">
                            <input type="hidden" name="id" value="{{ $item->wishlistable->id }}">
                            <button type="submit" class="btn-primary" style="width: 100%; padding: 8px; font-size: 10px;">Add to Cart</button>
                        </form>
                        <form action="{{ route('wishlist.remove', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: rgba(255,50,50,0.1); border: 1px solid rgba(255,50,50,0.3); color: #ff3232; padding: 8px 12px; border-radius: 4px; cursor: pointer;">✕</button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>
        @endif
    </div>
</section>

@endsection