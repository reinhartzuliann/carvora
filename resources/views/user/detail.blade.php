@extends('layouts.user')

@section('content')
    <style>
        .detail-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back-link {
            display: inline-block;
            color: #6b7280;
            text-decoration: none;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .detail-box {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .img-large-box {
            background-color: #f3f4f6;
            border-radius: 12px;
            height: 300px;
            overflow: hidden;
        }

        .img-large-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .info-right {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .detail-title {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .detail-price {
            font-size: 22px;
            color: #3b82f6;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .desc-title {
            font-size: 12px;
            text-transform: uppercase;
            color: #9ca3af;
            letter-spacing: 1px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .desc-text {
            color: #4b5563;
            line-height: 1.6;
            font-size: 14px;
        }

        .btn-buy-full {
            background-color: #3b82f6;
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
        }
    </style>

    <div class="detail-container">
        <a href="{{ route('shop') }}" class="back-link">&larr; Kembali ke Shop</a>

        <div class="detail-box">
            <div class="img-large-box">
                <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}">
            </div>
            <div class="info-right">
                <div>
                    <h1 class="detail-title">{{ $car->name }}</h1>
                    <div class="detail-price">Rp {{ number_format($car->price, 0, ',', '.') }}</div>
                    <div style="border-top: 1px solid #f3f4f6; pt: 15px;">
                        <div class="desc-title">Spesifikasi Mobil</div>
                        <p class="desc-text">{{ $car->description }}</p>
                    </div>
                </div>
                <form action="{{ route('cart.add', $car->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-buy-full">Tambahkan Ke Keranjang</button>
                </form>
            </div>
        </div>
    </div>
@endsection
