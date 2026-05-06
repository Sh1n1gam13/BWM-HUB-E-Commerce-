@extends('layouts.app')

@section('title', $service->name ?? 'Service')

@section('content')

<section style="padding: 140px 0 100px;">
    <div style="max-width: 1400px; margin: 0 auto; padding: 0 40px;">

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: start;">

            {{-- Service Image --}}
            <div style="background: rgba(15,15,45,0.8); border: 1px solid rgba(123,47,255,0.2); border-radius: 16px; height: 500px; display: flex; align-items: center; justify-content: center; font-size: 120px;">
                🎨
            </div>

            {{-- Service Info --}}
            <div>
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #7b2fff; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 15px;">{{ $service->category->name ?? 'Service' }}</div>
                <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(24px, 3vw, 40px); font-weight: 700; color: #e2e8f0; margin-bottom: 20px;">{{ $service->name ?? 'Service Name' }}</h1>
                <div style="font-family: 'Orbitron', monospace; font-size: 28px; color: #7b2fff; margin-bottom: 30px;">From ₱{{ number_format($service->starting_price ?? 0, 2) }}</div>
                <p style="font-family: 'Rajdhani', sans-serif; font-size: 16px; color: #64748b; line-height: 1.8; margin-bottom: 30px;">{{ $service->description ?? 'No description available.' }}</p>

                {{-- Features --}}
                @if(!empty($service->features))
                <div style="margin-bottom: 35px;">
                    <h4 style="font-family: 'Orbitron', monospace; font-size: 13px; color: #00f0ff; letter-spacing: 2px; margin-bottom: 15px;">WHAT'S INCLUDED</h4>
                    @foreach($service->features as $feature)
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                        <div style="width: 6px; height: 6px; background: #00f0ff; border-radius: 50%;"></div>
                        <span style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #94a3b8;">{{ $feature }}</span>
                    </div>
                    @endforeach
                </div>
                @endif

                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="#" class="btn-primary">Order Now</a>
                    <a href="{{ route('services.index') }}" class="btn-outline">Back to Services</a>
                </div>

                {{-- Delivery Time --}}
                <div style="margin-top: 30px; padding: 20px; background: rgba(123,47,255,0.05); border: 1px solid rgba(123,47,255,0.1); border-radius: 8px;">
                    <span style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b;">Delivery Time: </span>
                    <span style="font-family: 'Orbitron', monospace; font-size: 14px; color: #7b2fff;">{{ $service->delivery_time ?? 'Custom' }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection