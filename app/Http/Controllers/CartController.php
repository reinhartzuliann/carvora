<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('user.cart', compact('cart'));
    }

    public function addToCart($id)
    {
        $car = Car::findOrFail($id);
        $cart = session()->get('cart', []);

        // Jika mobil sudah ada di cart, kita cukup tambahkan quantity-nya (opsional untuk e-commerce mobil)
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Jika belum ada, masukkan data baru ke session cart
            $cart[$id] = [
                "name" => $car->name,
                "quantity" => 1,
                "price" => $car->price,
                "image" => $car->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Mobil berhasil ditambahkan ke keranjang!');
    }

    public function checkout()
    {
        // Karena route ini dilindungi middleware 'auth', otomatis hanya yang sudah login yang bisa masuk ke sini
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop')->with('error', 'Keranjang kamu masih kosong!');
        }
        return view('user.checkout', compact('cart'));
    }
    public function processPayment(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        // Hitung total
        $total = array_sum(array_column($cart, 'price'));

        // Simpan data untuk bukti pembayaran
        $paymentData = [
            'order_id' => 'INV-' . time(),
            'items' => $cart,
            'total' => $total,
            'date' => now()->format('d M Y, H:i')
        ];

        // Kosongkan keranjang
        session()->forget('cart');

        // Redirect ke halaman bukti dengan data
        return view('payment_success', compact('paymentData'));
    }
}
