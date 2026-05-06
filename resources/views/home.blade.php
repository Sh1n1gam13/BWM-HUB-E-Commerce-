@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- Hero Section --}}
<section style="min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; padding-top: 80px;">
    
    {{-- Background Effects --}}
    <div style="position: absolute; top: 20%; left: 10%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(0,240,255,0.08) 0%, transparent 70%); pointer-events: none;"></div>
    <div style="position: absolute; bottom: 20%; right: 10%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(123,47,255,0.08) 0%, transparent 70%); pointer-events: none;"></div>

    <div style="max-width: 1400px; margin: 0 auto; padding: 0 40px; display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;">
        
        {{-- Left Content --}}
        <div style="animation: fadeInUp 0.8s ease forwards;">
            <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(0,240,255,0.05); border: 1px solid rgba(0,240,255,0.2); border-radius: 100px; padding: 6px 16px; margin-bottom: 30px;">
                <div style="width: 6px; height: 6px; background: #00f0ff; border-radius: 50%; animation: pulse-glow 2s infinite;"></div>
                <span style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #00f0ff; letter-spacing: 2px; text-transform: uppercase;">Creative Marketplace</span>
            </div>

            <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(36px, 5vw, 64px); font-weight: 900; line-height: 1.1; margin-bottom: 25px;">
                <span style="color: #e2e8f0;">WHERE ART</span><br>
                <span style="background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">MEETS</span><br>
                <span style="color: #e2e8f0;">TECHNOLOGY</span>
            </h1>

            <p style="color: #64748b; font-family: 'Rajdhani', sans-serif; font-size: 18px; line-height: 1.8; margin-bottom: 40px; max-width: 480px;">
                Discover premium digital art, custom T-shirts, and professional creative services. From logo design to web development — all in one futuristic hub.
            </p>

            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <a href="{{ route('products.index') }}" class="btn-primary">Explore Products</a>
                <a href="{{ route('services.index') }}" class="btn-outline">Our Services</a>
            </div>

            {{-- Stats --}}
            <div style="display: flex; gap: 40px; margin-top: 60px; padding-top: 40px; border-top: 1px solid rgba(255,255,255,0.05);">
                <div>
                    <div style="font-family: 'Orbitron', monospace; font-size: 28px; font-weight: 700; color: #00f0ff;">50+</div>
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b; letter-spacing: 1px;">Products</div>
                </div>
                <div>
                    <div style="font-family: 'Orbitron', monospace; font-size: 28px; font-weight: 700; color: #7b2fff;">20+</div>
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b; letter-spacing: 1px;">Services</div>
                </div>
                <div>
                    <div style="font-family: 'Orbitron', monospace; font-size: 28px; font-weight: 700; color: #00f0ff;">100+</div>
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b; letter-spacing: 1px;">Clients</div>
                </div>
            </div>
        </div>

        {{-- Right Visual --}}
        <div style="position: relative; display: flex; align-items: center; justify-content: center; animation: float 4s ease-in-out infinite;">
            {{-- Main Card --}}
            <div style="width: 380px; height: 480px; background: rgba(15,15,45,0.8); border: 1px solid rgba(0,240,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; position: relative; backdrop-filter: blur(20px);">
                <div style="text-align: center;">
                    <div style="width: 120px; height: 120px; background: linear-gradient(135deg, #00f0ff, #7b2fff); border-radius: 50%; margin: 0 auto 25px; display: flex; align-items: center; justify-content: center; font-size: 48px;">🎨</div>
                    <div style="font-family: 'Orbitron', monospace; font-size: 16px; color: #e2e8f0; margin-bottom: 10px;">Creative Hub</div>
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b;">Art • Design • Innovation</div>
                </div>

                {{-- Floating Tags --}}
                <div style="position: absolute; top: 30px; left: -60px; background: rgba(0,240,255,0.1); border: 1px solid rgba(0,240,255,0.3); border-radius: 8px; padding: 10px 16px; backdrop-filter: blur(10px);">
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #00f0ff;">🖼️ Digital Art</div>
                </div>
                <div style="position: absolute; top: 100px; right: -70px; background: rgba(123,47,255,0.1); border: 1px solid rgba(123,47,255,0.3); border-radius: 8px; padding: 10px 16px; backdrop-filter: blur(10px);">
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #7b2fff;">👕 Custom T-Shirts</div>
                </div>
                <div style="position: absolute; bottom: 100px; left: -80px; background: rgba(0,240,255,0.1); border: 1px solid rgba(0,240,255,0.3); border-radius: 8px; padding: 10px 16px; backdrop-filter: blur(10px);">
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #00f0ff;">🌐 Web Design</div>
                </div>
                <div style="position: absolute; bottom: 30px; right: -60px; background: rgba(123,47,255,0.1); border: 1px solid rgba(123,47,255,0.3); border-radius: 8px; padding: 10px 16px; backdrop-filter: blur(10px);">
                    <div style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #7b2fff;">✨ Logo Design</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Featured Products Section --}}
<section style="padding: 100px 0; position: relative;">
    <div style="max-width: 1400px; margin: 0 auto; padding: 0 40px;">
        
        {{-- Section Header --}}
        <div style="text-align: center; margin-bottom: 60px;">
            <div style="display: inline-flex; align-items: center; gap: 8px; margin-bottom: 15px;">
                <div style="width: 40px; height: 1px; background: #00f0ff;"></div>
                <span style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #00f0ff; letter-spacing: 3px; text-transform: uppercase;">Our Collection</span>
                <div style="width: 40px; height: 1px; background: #00f0ff;"></div>
            </div>
            <h2 style="font-family: 'Orbitron', monospace; font-size: clamp(24px, 3vw, 40px); font-weight: 700; color: #e2e8f0;">Featured <span style="background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Products</span></h2>
        </div>

        {{-- Products Grid --}}
        @if($featuredProducts->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px;">
            @foreach($featuredProducts as $product)
            <div class="bwm-card" style="overflow: hidden;">
                <div style="height: 200px; background: linear-gradient(135deg, rgba(0,240,255,0.1), rgba(123,47,255,0.1)); display: flex; align-items: center; justify-content: center; font-size: 60px;">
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
            @endforeach
        </div>
        @else
        {{-- Placeholder when no products --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px;">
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
        </div>
        @endif

        <div style="text-align: center; margin-top: 50px;">
            <a href="{{ route('products.index') }}" class="btn-outline">View All Products</a>
        </div>
    </div>
</section>

{{-- Services Section --}}
<section style="padding: 100px 0; background: rgba(15,15,45,0.3);">
    <div style="max-width: 1400px; margin: 0 auto; padding: 0 40px;">

        {{-- Section Header --}}
        <div style="text-align: center; margin-bottom: 60px;">
            <div style="display: inline-flex; align-items: center; gap: 8px; margin-bottom: 15px;">
                <div style="width: 40px; height: 1px; background: #7b2fff;"></div>
                <span style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #7b2fff; letter-spacing: 3px; text-transform: uppercase;">What We Offer</span>
                <div style="width: 40px; height: 1px; background: #7b2fff;"></div>
            </div>
            <h2 style="font-family: 'Orbitron', monospace; font-size: clamp(24px, 3vw, 40px); font-weight: 700; color: #e2e8f0;">Our <span style="background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Services</span></h2>
        </div>

        {{-- Services Grid --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px;">
            @php
                $serviceItems = [
                    ['icon' => '🌐', 'title' => 'Web Design', 'desc' => 'Modern, responsive websites tailored to your brand identity and business goals.', 'price' => 'From ₱5,000'],
                    ['icon' => '✏️', 'title' => 'Logo Design', 'desc' => 'Unique, memorable logos that capture your brand essence and stand out.', 'price' => 'From ₱1,500'],
                    ['icon' => '🎨', 'title' => 'Graphic Design', 'desc' => 'Eye-catching visuals for print and digital media that communicate your message.', 'price' => 'From ₱800'],
                    ['icon' => '📊', 'title' => 'Presentation Design', 'desc' => 'Professional slides that impress your audience and deliver your message clearly.', 'price' => 'From ₱1,000'],
                    ['icon' => '📱', 'title' => 'Social Media Design', 'desc' => 'Scroll-stopping content designed for Instagram, Facebook, and more.', 'price' => 'From ₱500'],
                    ['icon' => '🖨️', 'title' => 'Print Design', 'desc' => 'Tarpaulins, flyers, business cards, and all print materials designed beautifully.', 'price' => 'From ₱300'],
                ];
            @endphp

            @foreach($serviceItems as $service)
            <div class="bwm-card" style="padding: 35px;">
                <div style="font-size: 40px; margin-bottom: 20px;">{{ $service['icon'] }}</div>
                <h3 style="font-family: 'Orbitron', monospace; font-size: 15px; color: #e2e8f0; margin-bottom: 12px;">{{ $service['title'] }}</h3>
                <p style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #64748b; line-height: 1.7; margin-bottom: 20px;">{{ $service['desc'] }}</p>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-family: 'Orbitron', monospace; font-size: 13px; color: #7b2fff;">{{ $service['price'] }}</span>
                    <a href="{{ route('services.index') }}" style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #00f0ff; text-decoration: none; letter-spacing: 1px;">Learn More →</a>
                </div>
            </div>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: 50px;">
            <a href="{{ route('services.index') }}" class="btn-primary">View All Services</a>
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section style="padding: 120px 0; position: relative; overflow: hidden;">
    <div style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,240,255,0.05), rgba(123,47,255,0.05));"></div>
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 600px; height: 600px; background: radial-gradient(circle, rgba(0,240,255,0.08) 0%, transparent 70%); pointer-events: none;"></div>
    
    <div style="max-width: 800px; margin: 0 auto; padding: 0 40px; text-align: center; position: relative;">
        <h2 style="font-family: 'Orbitron', monospace; font-size: clamp(28px, 4vw, 52px); font-weight: 900; color: #e2e8f0; margin-bottom: 25px; line-height: 1.2;">
            Ready to Create<br>
            <span style="background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Something Amazing?</span>
        </h2>
        <p style="font-family: 'Rajdhani', sans-serif; font-size: 18px; color: #64748b; margin-bottom: 40px; line-height: 1.8;">
            Join BWM-HUB today and get access to premium creative products and professional services.
        </p>
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('register') }}" class="btn-primary">Get Started Free</a>
            <a href="{{ route('services.index') }}" class="btn-outline">Browse Services</a>
        </div>
    </div>
</section>

@endsection