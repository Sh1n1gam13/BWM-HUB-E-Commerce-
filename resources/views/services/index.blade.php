@extends('layouts.app')

@section('title', 'Services')

@section('content')

<section style="padding: 140px 0 100px; position: relative;">
    <div style="max-width: 1400px; margin: 0 auto; padding: 0 40px;">

        {{-- Header --}}
        <div style="margin-bottom: 60px;">
            <div style="display: inline-flex; align-items: center; gap: 8px; margin-bottom: 15px;">
                <div style="width: 40px; height: 1px; background: #7b2fff;"></div>
                <span style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #7b2fff; letter-spacing: 3px; text-transform: uppercase;">What We Offer</span>
                <div style="width: 40px; height: 1px; background: #7b2fff;"></div>
            </div>
            <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(28px, 4vw, 52px); font-weight: 900; color: #e2e8f0;">Our <span style="background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Services</span></h1>
        </div>

        {{-- Services Grid --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px;">
            @forelse($services as $service)
            <div class="bwm-card" style="padding: 35px;">
                <div style="font-size: 40px; margin-bottom: 20px;">🎨</div>
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 12px; color: #7b2fff; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px;">{{ $service->category->name ?? 'Service' }}</div>
                <h3 style="font-family: 'Orbitron', monospace; font-size: 16px; color: #e2e8f0; margin-bottom: 12px;">{{ $service->name }}</h3>
                <p style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #64748b; line-height: 1.7; margin-bottom: 25px;">{{ Str::limit($service->description, 100) }}</p>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-family: 'Orbitron', monospace; font-size: 16px; color: #7b2fff;">From ₱{{ number_format($service->starting_price, 2) }}</span>
                    <a href="{{ route('services.show', $service->slug) }}" class="btn-primary" style="padding: 8px 18px; font-size: 10px;">Details</a>
                </div>
            </div>
            @empty
            @php
                $placeholders = [
                    ['icon' => '🌐', 'title' => 'Web Design', 'price' => '5,000.00'],
                    ['icon' => '✏️', 'title' => 'Logo Design', 'price' => '1,500.00'],
                    ['icon' => '🎨', 'title' => 'Graphic Design', 'price' => '800.00'],
                    ['icon' => '📊', 'title' => 'Presentation Design', 'price' => '1,000.00'],
                    ['icon' => '📱', 'title' => 'Social Media Design', 'price' => '500.00'],
                    ['icon' => '🖨️', 'title' => 'Print Design', 'price' => '300.00'],
                ];
            @endphp
            @foreach($placeholders as $placeholder)
            <div class="bwm-card" style="padding: 35px;">
                <div style="font-size: 40px; margin-bottom: 20px;">{{ $placeholder['icon'] }}</div>
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 12px; color: #7b2fff; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px;">Service</div>
                <h3 style="font-family: 'Orbitron', monospace; font-size: 16px; color: #e2e8f0; margin-bottom: 12px;">{{ $placeholder['title'] }}</h3>
                <p style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #64748b; line-height: 1.7; margin-bottom: 25px;">Professional {{ $placeholder['title'] }} service tailored to your needs.</p>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-family: 'Orbitron', monospace; font-size: 16px; color: #7b2fff;">From ₱{{ $placeholder['price'] }}</span>
                    <a href="#" class="btn-primary" style="padding: 8px 18px; font-size: 10px;">Details</a>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($services->hasPages())
        <div style="margin-top: 60px; display: flex; justify-content: center;">
            {{ $services->links() }}
        </div>
        @endif

    </div>
</section>

@endsection