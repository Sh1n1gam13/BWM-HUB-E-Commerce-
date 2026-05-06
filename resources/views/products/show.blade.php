@extends('layouts.app')

@section('title', $product->name ?? 'Product')

@section('content')

<section style="padding: 140px 0 100px;">
    <div style="max-width: 1400px; margin: 0 auto; padding: 0 40px;">
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: start;">
            
            {{-- Product Image --}}
            <div style="background: rgba(15,15,45,0.8); border: 1px solid rgba(0,240,255,0.1); border-radius: 16px; height: 500px; display: flex; align-items: center; justify-content: center; font-size: 120px;">
                🎨
            </div>

            {{-- Product Info --}}
            <div>
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #00f0ff; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 15px;">{{ $product->category->name ?? 'Product' }}</div>
                <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(24px, 3vw, 40px); font-weight: 700; color: #e2e8f0; margin-bottom: 20px;">{{ $product->name ?? 'Product Name' }}</h1>
                <div style="font-family: 'Orbitron', monospace; font-size: 36px; color: #00f0ff; margin-bottom: 30px;">₱{{ number_format($product->price ?? 0, 2) }}</div>
                <p style="font-family: 'Rajdhani', sans-serif; font-size: 16px; color: #64748b; line-height: 1.8; margin-bottom: 40px;">{{ $product->description ?? 'No description available.' }}</p>
                
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="#" class="btn-primary">Add to Cart</a>
                    <a href="{{ route('products.index') }}" class="btn-outline">Back to Products</a>
                </div>

                {{-- Stock --}}
                <div style="margin-top: 30px; padding: 20px; background: rgba(0,240,255,0.05); border: 1px solid rgba(0,240,255,0.1); border-radius: 8px;">
                    <span style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b;">Stock Available: </span>
                    <span style="font-family: 'Orbitron', monospace; font-size: 14px; color: #00f0ff;">{{ $product->stock ?? 0 }} units</span>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection