@extends('layouts.app')

@section('title', 'Products')

@section('content')

<section style="padding: 140px 0 100px; position: relative;">
    <div style="max-width: 1400px; margin: 0 auto; padding: 0 40px;">
        
        {{-- Header --}}
        <div style="margin-bottom: 60px;">
            <div style="display: inline-flex; align-items: center; gap: 8px; margin-bottom: 15px;">
                <div style="width: 40px; height: 1px; background: #00f0ff;"></div>
                <span style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #00f0ff; letter-spacing: 3px; text-transform: uppercase;">BWM-HUB Store</span>
                <div style="width: 40px; height: 1px; background: #00f0ff;"></div>
            </div>
            <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(28px, 4vw, 52px); font-weight: 900; color: #e2e8f0;">All <span style="background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Products</span></h1>
        </div>

        {{-- Products Grid --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px;">
            @forelse($products as $product)
            <div class="bwm-card" style="overflow: hidden;">
                <div style="height: 200px; background: linear-gradient(135deg, rgba(0,240,255,0.05), rgba(123,47,255,0.05)); display: flex; align-items: center; justify-content: center; font-size: 60px;">
                    🎨
                </div>
                <div style="padding: 25px;">
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 12px; color: #00f0ff; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px;">{{ $product->category->name ?? 'Product' }}</div>
                    <h3 style="font-family: 'Orbitron', monospace; font-size: 15px; color: #e2e8f0; margin-bottom: 10px;">{{ $product->name }}</h3>
                    <p style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b; margin-bottom: 20px; line-height: 1.6;">{{ Str::limit($product->description, 80) }}</p>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-family: 'Orbitron', monospace; font-size: 18px; color: #00f0ff;">₱{{ number_format($product->price, 2) }}</span>
                        <a href="{{ route('products.show', $product->slug) }}" class="btn-primary" style="padding: 8px 18px; font-size: 10px;">View</a>
                    </div>
                </div>
            </div>
            @empty
            {{-- Placeholder --}}
            @for($i = 0; $i < 6; $i++)
            <div class="bwm-card" style="overflow: hidden;">
                <div style="height: 200px; background: linear-gradient(135deg, rgba(0,240,255,0.05), rgba(123,47,255,0.05)); display: flex; align-items: center; justify-content: center; font-size: 60px;">
                    {{ ['🎨','👕','🖼️','✏️','🎭','💎'][$i] }}
                </div>
                <div style="padding: 25px;">
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 12px; color: #00f0ff; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px;">Category</div>
                    <h3 style="font-family: 'Orbitron', monospace; font-size: 15px; color: #e2e8f0; margin-bottom: 10px;">Product Name</h3>
                    <p style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b; margin-bottom: 20px; line-height: 1.6;">Placeholder product description goes here.</p>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-family: 'Orbitron', monospace; font-size: 18px; color: #00f0ff;">₱0.00</span>
                        <a href="#" class="btn-primary" style="padding: 8px 18px; font-size: 10px;">View</a>
                    </div>
                </div>
            </div>
            @endfor
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
        <div style="margin-top: 60px; display: flex; justify-content: center;">
            {{ $products->links() }}
        </div>
        @endif

    </div>
</section>

@endsection