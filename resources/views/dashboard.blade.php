@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<section style="padding: 140px 0 100px;">
    <div style="max-width: 1400px; margin: 0 auto; padding: 0 40px;">

        {{-- Header --}}
        <div style="margin-bottom: 40px;">
            <div style="display: inline-flex; align-items: center; gap: 8px; margin-bottom: 15px;">
                <div style="width: 40px; height: 1px; background: #00f0ff;"></div>
                <span style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #00f0ff; letter-spacing: 3px; text-transform: uppercase;">My Account</span>
                <div style="width: 40px; height: 1px; background: #00f0ff;"></div>
            </div>
            <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(24px, 3vw, 40px); font-weight: 700; color: #e2e8f0;">Welcome, <span style="background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ auth()->user()->name }}!</span></h1>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
        <div style="background: rgba(0,240,255,0.1); border: 1px solid rgba(0,240,255,0.3); border-radius: 8px; padding: 15px 20px; margin-bottom: 25px; color: #00f0ff; font-family: 'Rajdhani', sans-serif; font-size: 15px;">
            {{ session('success') }}
        </div>
        @endif

        {{-- Stats Cards --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">

            <div class="bwm-card" style="padding: 25px; text-align: center;">
                <div style="font-size: 35px; margin-bottom: 10px;">📦</div>
                <div style="font-family: 'Orbitron', monospace; font-size: 28px; color: #00f0ff; margin-bottom: 5px;">{{ $totalOrders }}</div>
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b; letter-spacing: 1px;">Total Orders</div>
            </div>

            <div class="bwm-card" style="padding: 25px; text-align: center;">
                <div style="font-size: 35px; margin-bottom: 10px;">⏳</div>
                <div style="font-family: 'Orbitron', monospace; font-size: 28px; color: #f59e0b; margin-bottom: 5px;">{{ $pendingOrders }}</div>
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b; letter-spacing: 1px;">Pending Orders</div>
            </div>

            <div class="bwm-card" style="padding: 25px; text-align: center;">
                <div style="font-size: 35px; margin-bottom: 10px;">✅</div>
                <div style="font-family: 'Orbitron', monospace; font-size: 28px; color: #10b981; margin-bottom: 5px;">{{ $completedOrders }}</div>
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b; letter-spacing: 1px;">Completed</div>
            </div>

            <div class="bwm-card" style="padding: 25px; text-align: center;">
                <div style="font-size: 35px; margin-bottom: 10px;">💰</div>
                <div style="font-family: 'Orbitron', monospace; font-size: 22px; color: #7b2fff; margin-bottom: 5px;">₱{{ number_format($totalSpent, 2) }}</div>
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b; letter-spacing: 1px;">Total Spent</div>
            </div>

            <div class="bwm-card" style="padding: 25px; text-align: center;">
                <div style="font-size: 35px; margin-bottom: 10px;">🛒</div>
                <div style="font-family: 'Orbitron', monospace; font-size: 28px; color: #00f0ff; margin-bottom: 5px;">{{ $cartCount }}</div>
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b; letter-spacing: 1px;">Cart Items</div>
            </div>

            <div class="bwm-card" style="padding: 25px; text-align: center;">
                <div style="font-size: 35px; margin-bottom: 10px;">❤️</div>
                <div style="font-family: 'Orbitron', monospace; font-size: 28px; color: #7b2fff; margin-bottom: 5px;">{{ $wishlistCount }}</div>
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b; letter-spacing: 1px;">Wishlist</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px; align-items: start;">

            {{-- Recent Orders --}}
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2 style="font-family: 'Orbitron', monospace; font-size: 18px; color: #e2e8f0;">Recent Orders</h2>
                    <a href="{{ route('orders.index') }}" style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #00f0ff; text-decoration: none;">View All →</a>
                </div>

                @if($recentOrders->isEmpty())
                <div class="bwm-card" style="padding: 40px; text-align: center;">
                    <div style="font-size: 40px; margin-bottom: 15px;">📦</div>
                    <p style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #64748b;">No orders yet</p>
                </div>
                @else
                <div class="bwm-card" style="overflow: hidden;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid rgba(0,240,255,0.1);">
                                <th style="font-family: 'Orbitron', monospace; font-size: 10px; color: #00f0ff; letter-spacing: 2px; padding: 15px 20px; text-align: left;">ORDER #</th>
                                <th style="font-family: 'Orbitron', monospace; font-size: 10px; color: #00f0ff; letter-spacing: 2px; padding: 15px 20px; text-align: left;">TOTAL</th>
                                <th style="font-family: 'Orbitron', monospace; font-size: 10px; color: #00f0ff; letter-spacing: 2px; padding: 15px 20px; text-align: left;">STATUS</th>
                                <th style="font-family: 'Orbitron', monospace; font-size: 10px; color: #00f0ff; letter-spacing: 2px; padding: 15px 20px; text-align: left;">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                                <td style="padding: 15px 20px; font-family: 'Orbitron', monospace; font-size: 12px; color: #00f0ff;">{{ $order->order_number }}</td>
                                <td style="padding: 15px 20px; font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #e2e8f0;">₱{{ number_format($order->total, 2) }}</td>
                                <td style="padding: 15px 20px;">
                                    @php $statusColors = ['pending' => '#f59e0b', 'processing' => '#00f0ff', 'completed' => '#10b981', 'cancelled' => '#ff3232']; @endphp
                                    <span style="font-family: 'Rajdhani', sans-serif; font-size: 12px; color: {{ $statusColors[$order->status] ?? '#64748b' }}; background: {{ $statusColors[$order->status] ?? '#64748b' }}22; padding: 3px 10px; border-radius: 100px;">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td style="padding: 15px 20px;">
                                    <a href="{{ route('orders.show', $order->id) }}" style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #00f0ff; text-decoration: none;">View →</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>

            {{-- Right Sidebar --}}
            <div>
                {{-- Quick Links --}}
                <div class="bwm-card" style="padding: 25px; margin-bottom: 25px;">
                    <h3 style="font-family: 'Orbitron', monospace; font-size: 14px; color: #e2e8f0; margin-bottom: 20px;">Quick Links</h3>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <a href="{{ route('cart.index') }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; background: rgba(0,240,255,0.05); border: 1px solid rgba(0,240,255,0.1); border-radius: 6px; text-decoration: none; color: #e2e8f0; font-family: 'Rajdhani', sans-serif; font-size: 15px; transition: all 0.3s;" onmouseover="this.style.borderColor='rgba(0,240,255,0.4)'" onmouseout="this.style.borderColor='rgba(0,240,255,0.1)'">
                            🛒 My Cart <span style="margin-left: auto; color: #00f0ff;">{{ $cartCount }}</span>
                        </a>
                        <a href="{{ route('wishlist.index') }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; background: rgba(0,240,255,0.05); border: 1px solid rgba(0,240,255,0.1); border-radius: 6px; text-decoration: none; color: #e2e8f0; font-family: 'Rajdhani', sans-serif; font-size: 15px; transition: all 0.3s;" onmouseover="this.style.borderColor='rgba(0,240,255,0.4)'" onmouseout="this.style.borderColor='rgba(0,240,255,0.1)'">
                            ❤️ Wishlist <span style="margin-left: auto; color: #7b2fff;">{{ $wishlistCount }}</span>
                        </a>
                        <a href="{{ route('orders.index') }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; background: rgba(0,240,255,0.05); border: 1px solid rgba(0,240,255,0.1); border-radius: 6px; text-decoration: none; color: #e2e8f0; font-family: 'Rajdhani', sans-serif; font-size: 15px; transition: all 0.3s;" onmouseover="this.style.borderColor='rgba(0,240,255,0.4)'" onmouseout="this.style.borderColor='rgba(0,240,255,0.1)'">
                            📦 My Orders <span style="margin-left: auto; color: #00f0ff;">{{ $totalOrders }}</span>
                        </a>
                        <a href="{{ route('notifications.index') }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; background: rgba(0,240,255,0.05); border: 1px solid rgba(0,240,255,0.1); border-radius: 6px; text-decoration: none; color: #e2e8f0; font-family: 'Rajdhani', sans-serif; font-size: 15px; transition: all 0.3s;" onmouseover="this.style.borderColor='rgba(0,240,255,0.4)'" onmouseout="this.style.borderColor='rgba(0,240,255,0.1)'">
                            🔔 Notifications <span style="margin-left: auto; color: #7b2fff;">{{ $notifications->count() }}</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; background: rgba(0,240,255,0.05); border: 1px solid rgba(0,240,255,0.1); border-radius: 6px; text-decoration: none; color: #e2e8f0; font-family: 'Rajdhani', sans-serif; font-size: 15px; transition: all 0.3s;" onmouseover="this.style.borderColor='rgba(0,240,255,0.4)'" onmouseout="this.style.borderColor='rgba(0,240,255,0.1)'">
                            ⚙️ Edit Profile
                        </a>
                    </div>
                </div>

                {{-- Recent Notifications --}}
                @if($notifications->count() > 0)
                <div class="bwm-card" style="padding: 25px;">
                    <h3 style="font-family: 'Orbitron', monospace; font-size: 14px; color: #e2e8f0; margin-bottom: 20px;">New Notifications</h3>
                    @foreach($notifications as $notification)
                    <div style="padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #e2e8f0; margin-bottom: 4px;">{{ $notification->title }}</div>
                        <div style="font-family: 'Rajdhani', sans-serif; font-size: 12px; color: #64748b;">{{ $notification->created_at->diffForHumans() }}</div>
                    </div>
                    @endforeach
                    <a href="{{ route('notifications.index') }}" style="display: block; margin-top: 15px; font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #00f0ff; text-decoration: none;">View All →</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection