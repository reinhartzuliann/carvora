@extends('layouts.user')

@section('content')
    <div
        style="max-width: 600px; margin: 50px auto; padding: 30px; background: white; border: 1px solid #ddd; border-radius: 12px; text-align: center;">
        <div style="font-size: 50px; color: #10b981;">✅</div>
        <h2 style="margin: 15px 0;">Pembayaran Berhasil!</h2>
        <p>Terima kasih, pesananmu sudah kami terima.</p>

        <div style="margin: 20px 0; border-top: 1px dashed #ccc; padding-top: 20px; text-align: left;">
            <p><strong>ID Transaksi:</strong> {{ $paymentData['order_id'] }}</p>

            <hr>
            @foreach ($paymentData['items'] as $item)
                <p>{{ $item['name'] }} - Rp {{ number_format($item['price']) }}</p>
            @endforeach
            <h3 style="margin-top: 15px;">Total: Rp {{ number_format($paymentData['total']) }}</h3>
        </div>

        <a href="{{ route('home') }}"
            style="display:inline-block; margin-top:20px; padding: 10px 25px; background: #3b82f6; color: white; text-decoration: none; border-radius: 6px;">Kembali
            ke Home</a>
    </div>
@endsection
