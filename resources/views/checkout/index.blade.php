@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

<section style="padding: 140px 0 100px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 40px;">

        <div style="margin-bottom: 40px;">
            <h1 style="font-family: 'Orbitron', monospace; font-size: clamp(24px, 3vw, 40px); font-weight: 700; color: #e2e8f0;">Check<span style="background: linear-gradient(135deg, #00f0ff, #7b2fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">out</span></h1>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 380px; gap: 30px; align-items: start;">

                {{-- Left: Payment --}}
                <div>
                    {{-- Payment Method --}}
                    <div class="bwm-card" style="padding: 30px; margin-bottom: 25px;">
                        <h3 style="font-family: 'Orbitron', monospace; font-size: 16px; color: #e2e8f0; margin-bottom: 25px;">Payment Method</h3>

                        {{-- GCash --}}
                        <label style="display: flex; align-items: center; gap: 15px; padding: 20px; border: 1px solid rgba(0,240,255,0.2); border-radius: 8px; cursor: pointer; margin-bottom: 15px; transition: all 0.3s;" id="gcash-label">
                            <input type="radio" name="payment_method" value="gcash" onchange="showPayment('gcash')" style="accent-color: #00f0ff;">
                            <div style="font-size: 28px;">📱</div>
                            <div>
                                <div style="font-family: 'Orbitron', monospace; font-size: 14px; color: #e2e8f0;">GCash</div>
                                <div style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #64748b;">Pay via GCash mobile wallet</div>
                            </div>
                        </label>

                        {{-- PayPal --}}
                        <label style="display: flex; align-items: center; gap: 15px; padding: 20px; border: 1px solid rgba(0,240,255,0.2); border-radius: 8px; cursor: pointer; margin-bottom: 15px; transition: all 0.3s;" id="paypal-label">
                            <input type="radio" name="payment_method" value="paypal" onchange="showPayment('paypal')" style="accent-color: #00f0ff;">
                            <div style="font-size: 28px;">💳</div>
                            <div>
                                <div style="font-family: 'Orbitron', monospace; font-size: 14px; color: #e2e8f0;">PayPal</div>
                                <div style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #64748b;">Pay via PayPal account</div>
                            </div>
                        </label>

                        {{-- COD --}}
                        <label style="display: flex; align-items: center; gap: 15px; padding: 20px; border: 1px solid rgba(0,240,255,0.2); border-radius: 8px; cursor: pointer; transition: all 0.3s;" id="cod-label">
                            <input type="radio" name="payment_method" value="cod" onchange="showPayment('cod')" style="accent-color: #00f0ff;">
                            <div style="font-size: 28px;">💵</div>
                            <div>
                                <div style="font-family: 'Orbitron', monospace; font-size: 14px; color: #e2e8f0;">Cash on Delivery</div>
                                <div style="font-family: 'Rajdhani', sans-serif; font-size: 13px; color: #64748b;">Pay when you receive your order</div>
                            </div>
                        </label>
                    </div>

                    {{-- GCash Details --}}
                    <div id="gcash-details" class="bwm-card" style="padding: 30px; margin-bottom: 25px; display: none;">
                        <h3 style="font-family: 'Orbitron', monospace; font-size: 14px; color: #00f0ff; margin-bottom: 20px; letter-spacing: 2px;">GCASH PAYMENT DETAILS</h3>
                        <div style="background: rgba(0,240,255,0.05); border: 1px solid rgba(0,240,255,0.2); border-radius: 8px; padding: 20px; margin-bottom: 20px; text-align: center;">
                            <div style="font-size: 60px; margin-bottom: 10px;">📱</div>
                            <div style="font-family: 'Orbitron', monospace; font-size: 20px; color: #00f0ff; margin-bottom: 5px;">0917 123 4567</div>
                            <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b;">Account Name: BWM-HUB</div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #94a3b8; display: block; margin-bottom: 8px;">Reference Number</label>
                            <input type="text" name="payment_reference" placeholder="Enter GCash reference number"
                                style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(0,240,255,0.2); border-radius: 6px; color: #e2e8f0; padding: 12px 16px; font-family: 'Rajdhani', sans-serif; font-size: 15px;">
                        </div>
                        <div>
                            <label style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #94a3b8; display: block; margin-bottom: 8px;">Upload Receipt Screenshot</label>
                            <input type="file" name="payment_receipt" accept="image/*"
                                style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(0,240,255,0.2); border-radius: 6px; color: #e2e8f0; padding: 12px 16px; font-family: 'Rajdhani', sans-serif; font-size: 15px;">
                        </div>
                    </div>

                    {{-- PayPal Details --}}
                    <div id="paypal-details" class="bwm-card" style="padding: 30px; margin-bottom: 25px; display: none;">
                        <h3 style="font-family: 'Orbitron', monospace; font-size: 14px; color: #00f0ff; margin-bottom: 20px; letter-spacing: 2px;">PAYPAL PAYMENT DETAILS</h3>
                        <div style="background: rgba(0,240,255,0.05); border: 1px solid rgba(0,240,255,0.2); border-radius: 8px; padding: 20px; margin-bottom: 20px; text-align: center;">
                            <div style="font-size: 60px; margin-bottom: 10px;">💳</div>
                            <div style="font-family: 'Orbitron', monospace; font-size: 18px; color: #00f0ff; margin-bottom: 5px;">bwmhub@paypal.com</div>
                            <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b;">Send payment to this PayPal email</div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #94a3b8; display: block; margin-bottom: 8px;">Transaction ID</label>
                            <input type="text" name="payment_reference" placeholder="Enter PayPal transaction ID"
                                style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(0,240,255,0.2); border-radius: 6px; color: #e2e8f0; padding: 12px 16px; font-family: 'Rajdhani', sans-serif; font-size: 15px;">
                        </div>
                        <div>
                            <label style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #94a3b8; display: block; margin-bottom: 8px;">Upload Receipt Screenshot</label>
                            <input type="file" name="payment_receipt" accept="image/*"
                                style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(0,240,255,0.2); border-radius: 6px; color: #e2e8f0; padding: 12px 16px; font-family: 'Rajdhani', sans-serif; font-size: 15px;">
                        </div>
                    </div>

                    {{-- Notes --}}
                    <div class="bwm-card" style="padding: 30px;">
                        <h3 style="font-family: 'Orbitron', monospace; font-size: 16px; color: #e2e8f0; margin-bottom: 20px;">Order Notes</h3>
                        <textarea name="notes" placeholder="Any special instructions or notes for your order..."
                            style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(0,240,255,0.2); border-radius: 6px; color: #e2e8f0; padding: 12px 16px; font-family: 'Rajdhani', sans-serif; font-size: 15px; height: 120px; resize: vertical;"></textarea>
                    </div>
                </div>

                {{-- Right: Order Summary --}}
                <div class="bwm-card" style="padding: 30px; position: sticky; top: 100px;">
                    <h3 style="font-family: 'Orbitron', monospace; font-size: 16px; color: #e2e8f0; margin-bottom: 25px;">Order Summary</h3>

                    @foreach($cartItems as $item)
                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                        <span style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #64748b;">{{ $item->name }} x{{ $item->quantity }}</span>
                        <span style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #e2e8f0;">₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                    </div>
                    @endforeach

                    <div style="border-top: 1px solid rgba(255,255,255,0.05); padding-top: 15px; margin-top: 15px; margin-bottom: 25px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="font-family: 'Orbitron', monospace; font-size: 14px; color: #e2e8f0;">Total</span>
                            <span style="font-family: 'Orbitron', monospace; font-size: 22px; color: #00f0ff;">₱{{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    @if($errors->any())
                    <div style="background: rgba(255,50,50,0.1); border: 1px solid rgba(255,50,50,0.3); border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                        @foreach($errors->all() as $error)
                        <div style="font-family: 'Rajdhani', sans-serif; font-size: 14px; color: #ff3232;">{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif

                    <button type="submit" class="btn-primary" style="width: 100%; text-align: center;">Place Order</button>
                    <a href="{{ route('cart.index') }}" class="btn-outline" style="width: 100%; text-align: center; display: block; margin-top: 12px;">Back to Cart</a>
                </div>
            </div>
        </form>
    </div>
</section>

@push('scripts')
<script>
function showPayment(method) {
    document.getElementById('gcash-details').style.display = 'none';
    document.getElementById('paypal-details').style.display = 'none';
    if (method === 'gcash') {
        document.getElementById('gcash-details').style.display = 'block';
    } else if (method === 'paypal') {
        document.getElementById('paypal-details').style.display = 'block';
    }
}
</script>
@endpush

@endsection