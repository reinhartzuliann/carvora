@extends('layouts.user')

@section('content')
    <style>
        .shop-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
            min-height: 70vh;
        }

        /* Alert Notifikasi Sukses Pembayaran */
        .payment-alert {
            background-color: #d1e7dd;
            border: 1px solid #badbcc;
            color: #0f5132;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Bar Filter Sesuai Mockup */
        .filter-bar {
            background-color: white;
            padding: 15px 20px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            margin-bottom: 40px;
            display: flex;
            gap: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .filter-input {
            border: 1px solid #d1d5db;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .filter-input:focus {
            border-color: #3b82f6;
        }

        /* Grid Katalog Mobil (Kotak Abu-abu Sesuai Gambar) */
        .shop-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        .car-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .car-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .car-img-wrapper {
            height: 170px;
            background-color: #e5e7eb;
            /* Warna abu-abu dasar sesuai mockup figma */
            overflow: hidden;
        }

        .car-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .car-info {
            padding: 15px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .car-name {
            font-weight: bold;
            font-size: 16px;
            color: #1f2937;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .car-price {
            color: #3b82f6;
            margin-bottom: 15px;
            font-weight: 600;
            font-size: 15px;
        }

        /* Tombol Aksi */
        .btn-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: auto;
        }

        .btn-shop-detail {
            display: block;
            text-align: center;
            background-color: #f3f4f6;
            color: #4b5563;
            text-decoration: none;
            padding: 8px 0;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.2s;
        }

        .btn-shop-detail:hover {
            background-color: #e5e7eb;
        }

        .btn-add-cart {
            background-color: #3b82f6;
            color: white;
            border: none;
            padding: 8px 0;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.2s;
        }

        .btn-add-cart:hover {
            background-color: #2563eb;
        }

        .empty-box {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 0;
            color: #9ca3af;
            font-size: 15px;
        }
    </style>

    <div class="shop-container">
        {{-- Notifikasi kalau payment buatan berhasil diklik --}}
        @if (session('payment_success'))
            <div class="payment-alert">
                🎉 {{ session('payment_success') }}
            </div>
        @endif

        {{-- Filter Bar --}}
        <div class="filter-bar">
            <input type="text" placeholder="Cari Merk..." class="filter-input" style="width: 250px;">
            <select class="filter-input" style="width: 180px; color: #4b5563;">
                <option>Semua Harga</option>
                <option>Di bawah 200jt</option>
                <option>Di atas 200jt</option>
            </select>
        </div>

        {{-- Grid List Mobil --}}
        <div class="shop-grid">
            @forelse($cars as $car)
                <div class="car-card">
                    <div class="car-img-wrapper">
                        @if ($car->image)
                            <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}">
                        @endif
                    </div>
                    <div class="car-info">
                        <div class="car-name">{{ $car->name }}</div>
                        <div class="car-price">Rp {{ number_format($car->price, 0, ',', '.') }}</div>

                        <div class="btn-group">
                            <a href="{{ route('shop.detail', $car->id) }}" class="btn-shop-detail">Detail</a>
                            <form action="{{ route('cart.add', $car->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-add-cart">+ Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-box">
                    <p>Stok Toko Kosong. Silakan isi produk lewat halaman admin.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[placeholder="Cari Merk..."]');
        const priceFilter = document.querySelector('select'); // Mengambil elemen select
        const carCards = document.querySelectorAll('.car-card');

        // Fungsi utama untuk memfilter
        function filterCars() {
            const searchTerm = searchInput.value.toLowerCase();
            const priceRange = priceFilter.value;

            carCards.forEach(card => {
                const carName = card.querySelector('.car-name').textContent.toLowerCase();
                // Mengambil harga, menghapus titik/format, lalu dijadikan angka (Integer)
                const priceText = card.querySelector('.car-price').textContent.replace(/[^0-9]/g, '');
                const price = parseInt(priceText);

                const matchName = carName.includes(searchTerm);
                let matchPrice = true;

                // Logika Filter Harga
                if (priceRange === 'Di bawah 200jt') {
                    matchPrice = price < 200000000;
                } else if (priceRange === 'Di atas 200jt') {
                    matchPrice = price >= 200000000;
                }

                // Tampilkan atau sembunyikan
                if (matchName && matchPrice) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Jalankan filter saat mengetik atau mengganti pilihan harga
        searchInput.addEventListener('input', filterCars);
        priceFilter.addEventListener('change', filterCars);
    });
</script>
