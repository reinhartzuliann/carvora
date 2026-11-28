<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Mengambil 4 mobil terbaru untuk ditampilkan di LandingPageHome bagian "Pilihan Terbaik"
        $cars = Car::latest()->take(4)->get();
        return view('user.home', compact('cars'));
    }

    public function shop()
    {
        // Mengambil semua data mobil untuk LandingPageShop
        $cars = Car::all();
        return view('user.shop', compact('cars'));
    }

    public function detail($id)
    {
        // LandingPageShopDetail
        $car = Car::findOrFail($id);
        return view('user.detail', compact('car'));
    }

    public function promo()
    {
        return view('user.promo');
    }
    public function privacy()
    {
        return view('user.privacy');
    }
}
