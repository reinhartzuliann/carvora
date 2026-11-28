@extends('layouts.user')

@section('content')
    <style>
        .cart-container {
            max-width: 700px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .cart-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .cart-card-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .checkout-box {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            margin-top: 25px;
        }

        .btn-next {
            background-color: #3b82f6;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
        }
    </style>

    <div class="cart-container">
        <h1 class="cart-title">Keranjang Belanja</h1>
        @php $total = 0; @endphp

        @forelse($cart as $id => $item)
            @php $total += $item['price'] * $item['quantity'] @endphp
            <div class="cart-card-item">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <img src="{{ asset('storage/' . $item['image']) }}"
                        style="width: 80px; height: 55px; object-fit: cover; border-radius: 4px;">
                    <div>
                        <h4 style="font-weight: bold;">{{ $item['name'] }}</h4>
                        <span style="font-size: 12px; color: #9ca3af;">Jumlah: {{ $item['quantity'] }} unit</span>
                    </div>
                </div>
                <div style="font-weight: 600; color: #3b82f6;">Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
            </div>
        @empty
            <div
                style="background: white; text-align: center; padding: 40px; border: 1px solid #e5e7eb; border-radius: 10px; color:#9ca3af;">
                Keranjang Kosong.</div>
        @endforelse

        @if (!empty($cart))
            <div class="checkout-box">
                <div
                    style="display: flex; justify-content: space-between; font-size: 18px; font-weight: bold; margin-bottom: 20px;">
                    <span>Total Estimasi:</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div style="text-align: right;">
                    <a href="{{ route('checkout') }}" class="btn-next">Lanjut ke Pembayaran &rarr;</a>
                </div>
            </div>
        @endif
    </div>
@endsection
