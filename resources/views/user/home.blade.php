@extends('layouts.user')

@section('content')
    <style>
        .hero-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
        }

        .hero-text {
            flex: 1;
        }

        .hero-text h1 {
            font-size: 46px;
            font-weight: 800;
            color: #111827;
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .hero-text h1 span {
            color: #3b82f6;
        }

        .hero-text p {
            color: #6b7280;
            font-size: 16px;
            margin-bottom: 30px;
            max-width: 420px;
            line-height: 1.6;
        }

        .btn-katalog {
            background-color: #fbbf24;
            color: #111827;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: background-color 0.2s;
        }

        .btn-katalog:hover {
            background-color: #f59e0b;
        }

        .hero-image-container {
            flex: 1;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            /* Kita set tinggi kaku agar Flexbox gak bikin jarak berlebih di atas/bawah */
            height: 400px;

            margin-top: 30px;
        }

        .circle-bg {
            position: absolute;
            width: 380px;
            height: 380px;
            background-color: #e0f2fe;
            border-radius: 50%;
            z-index: 1;
        }

        .hero-img {
            position: relative;
            z-index: 2;
            width: 130%;
            /* Membuat ukuran mobil lebih besar dari lingkaran abu/biru */
            max-width: 550px;
            /* Batas maksimal ukuran mobil */
            height: auto;
            object-fit: contain;
            /* Efek trik figma: Geser mobil agak ke kiri bawah agar roda memotong lingkaran secara estetik */
            transform: translate(-30px, 20px);
        }


        .section-title-container {
            max-width: 1200px;
            margin: 60px auto 20px;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-title {
            font-size: 24px;
            font-weight: bold;
            position: relative;
            padding-bottom: 8px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 4px;
            background-color: #3b82f6;
        }

        .grid-container {
            max-width: 1200px;
            margin: 0 auto 80px;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .car-card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .car-img-wrapper {
            background-color: #f3f4f6;
            height: 160px;
        }

        .car-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .car-info {
            padding: 15px;
        }

        .car-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #1f2937;
        }

        .car-price {
            color: #3b82f6;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 15px;
        }

        .btn-detail {
            display: block;
            text-align: center;
            border: 1px solid #3b82f6;
            color: #3b82f6;
            text-decoration: none;
            padding: 8px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-detail:hover {
            background-color: #3b82f6;
            color: white;
        }

        .empty-text {
            color: #9ca3af;
            grid-column: 1/-1;
            text-align: center;
            padding: 50px 0;
            font-size: 15px;
        }
    </style>

    <div class="hero-section">
        <div class="hero-text">
            <h1>Temukan mobil impian<br><span>di Carvora</span></h1>
            <p>Pilih mobil impian terbaik dengan harga murah dan proses yang cepat & aman.</p>
            <a href="{{ route('shop') }}" class="btn-katalog">Katalog &rarr;</a>
        </div>
        <div class="hero-image-container">
            <div class="circle-bg"></div>
            <img src="images/Mobil.png" alt="Mobil Utama" class="hero-img">
        </div>
    </div>

    <div class="section-title-container">
        <h2 class="section-title">Pilihan Terbaik</h2>
        <a href="{{ route('shop') }}"
            style="color: #3b82f6; text-decoration: none; font-size: 16px; font-weight: 500;">Lihat Semua -></a>
    </div>

    <div class="grid-container">
        @forelse($cars as $car)
            <div class="car-card">
                <div class="car-img-wrapper">
                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}">
                </div>
                <div class="car-info">
                    <div class="car-name">{{ $car->name }}</div>
                    <div class="car-price">Rp {{ number_format($car->price, 0, ',', '.') }}</div>
                    <a href="{{ route('shop.detail', $car->id) }}" class="btn-detail">Detail Spek</a>
                </div>
            </div>
        @empty
            <p class="empty-text">Belum ada mobil yang di-post oleh admin.</p>
        @endforelse
    </div>
@endsection
