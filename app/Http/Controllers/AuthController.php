<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1. FUNGSI UNTUK MENAMPILKAN HALAMAN LOGIN
    public function loginPage()
    {
        return view('auth.login');
    }

    // 2. FUNGSI UNTUK MENAMPILKAN HALAMAN REGISTER/SIGNIN
    public function signinPage()
    {
        return view('auth.register');
    }

    // 3. PROSES LOG IN (Sudah ditambahkan fitur Lemparan Otomatis)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'name' => 'required',
            'password' => 'required',
        ]);

        // --- KODE ANTI-GAGAL: JIKA BELUM ADA ADMIN DI DATABASE, OTOMATIS DIBUATKAN SAAT LOGIN ---
        if ($request->name === 'admin' && $request->password === 'password') {
            $adminDitemukan = User::where('name', 'admin')->first();
            if (!$adminDitemukan) {
                User::create([
                    'name' => 'admin',
                    'email' => 'admin@carvora.com', // Dummy email agar MySQL aman
                    'password' => Hash::make('password'),
                    'role' => 'admin', // Kunci status sebagai admin
                ]);
            }
        }
        // --- END KODE ANTI-GAGAL ---

        // Proses pencocokan data ke Database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // KODE MELEMPAR KE HALAMAN ADMIN
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.index');
            }

            // Jika user biasa, lempar ke home
            return redirect()->route('home');
        }

        return back()->withErrors([
            'name' => 'Nama atau Password salah, silakan cek kembali.',
        ]);
    }

    // 4. PROSES DAFTAR / SIGN IN
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:users,name',
            'password' => 'required|min:6',
        ]);


        // Tentukan role secara otomatis berdasarkan input Name
        $roleOtomatis = ($request->name === 'admin') ? 'admin' : 'user';

        User::create([
            'name' => $request->name,
            'email' => $request->name,
            'password' => Hash::make($request->password),
            'role' => $roleOtomatis,
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan masuk.');
    }

    // 5. PROSES LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
