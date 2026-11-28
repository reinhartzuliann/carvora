@extends('layouts.user')

@section('content')
    <div style="max-w: 450px; margin: 60px auto; padding: 0 20px;">
        <div
            style="background: white; border: 1px solid #e5e7eb; border-radius: 16px; padding: 30px; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
            <h2 style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">Simulasi Pembayaran</h2>
            <p style="color: #6b7280; font-size: 13px; margin-bottom: 25px;">Klik tombol di bawah ini untuk mengonfirmasi
                pembayaran virtual.</p>

            <form action="{{ route('payment.process') }}" method="POST">
                @csrf
                <div
                    style="background-color: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 15px; border-radius: 10px; font-family: monospace; font-size: 16px; font-weight: bold; letter-spacing: 1px; margin-bottom: 25px;">
                    MANDIRI VA: 8821-0012-9981
                </div>
                <button type="submit"
                    style="background-color: #3b82f6; color: white; border: none; padding: 12px 0; width: 100%; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 15px;">
                    SAYA SUDAH BAYAR
                </button>
            </form>
        </div>
    </div>
@endsection
