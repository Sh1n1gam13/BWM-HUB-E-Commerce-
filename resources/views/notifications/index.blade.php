@extends('layouts.app')

@section('title', 'Notifications')

@section('content')

<section style="padding: 140px 0 100px;">
    <div style="max-width: 800px; margin: 0 auto; padding: 0 40px;">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px;">
            <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(24px, 3vw, 40px); font-weight: 700; color: #e2e8f0;">Notifi<span style="background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">cations</span></h1>
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-outline" style="padding: 8px 20px; font-size: 11px;">Mark All Read</button>
            </form>
        </div>

        @forelse($notifications as $notification)
        <div class="bwm-card" style="padding: 25px; margin-bottom: 15px; display: flex; gap: 20px; align-items: start; {{ !$notification->is_read ? 'border-color: rgba(0,240,255,0.3);' : '' }}">
            @php
                $icons = ['success' => '✅', 'warning' => '⚠️', 'error' => '❌', 'info' => 'ℹ️'];
                $icon = $icons[$notification->type] ?? 'ℹ️';
            @endphp
            <div style="font-size: 24px;">{{ $icon }}</div>
            <div style="flex: 1;">
                <div style="font-family: 'Orbitron', monospace; font-size: 14px; color: #e2e8f0; margin-bottom: 5px;">{{ $notification->title }}</div>
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #64748b; margin-bottom: 10px;">{{ $notification->message }}</div>
                <div style="font-family: 'Rajdhani', sans-serif; font-size: 12px; color: #475569;">{{ $notification->created_at->diffForHumans() }}</div>
            </div>
            @if(!$notification->is_read)
            <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" style="background: transparent; border: 1px solid rgba(0,240,255,0.2); color: #00f0ff; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-family: 'Rajdhani', sans-serif; font-size: 12px;">Mark Read</button>
            </form>
            @endif
        </div>
        @empty
        <div style="text-align: center; padding: 80px 0;">
            <div style="font-size: 80px; margin-bottom: 20px;">🔔</div>
            <h2 style="font-family: 'Orbitron', monospace; font-size: 24px; color: #e2e8f0; margin-bottom: 15px;">No Notifications</h2>
            <p style="font-family: 'Rajdhani', sans-serif; font-size: 16px; color: #64748b;">You're all caught up!</p>
        </div>
        @endforelse

        <div style="margin-top: 30px;">
            {{ $notifications->links() }}
        </div>
    </div>
</section>

@endsection