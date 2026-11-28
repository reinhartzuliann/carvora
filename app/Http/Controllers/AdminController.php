<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // 1. Tampilan utama Admin
    public function index()
    {
        $cars = Car::all();
        return view('admin.index', compact('cars'));
    }

    // 2. Form Tambah Mobil
    public function create()
    {
        return view('admin.create');
    }

    // 3. Proses Simpan Data Mobil ke Database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Maksimal 2MB
        ]);

        // Berikan nilai default null agar aman dari error undefined variable
        $imagePath = null;

        // Handle Upload Gambar ke folder public/storage/cars
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cars', 'public');
        }

        Car::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.index')->with('success', 'Mobil baru berhasil diposting!');
    }

    // 4. Form Edit Data
    public function edit($id)
    {
        $car = Car::findOrFail($id);
        return view('admin.edit', compact('car'));
    }

    // 5. Proses Update Data (BAGIAN INI YANG KITA PERBAIKI TOTAL)
    public function update(Request $request, $id)
    {
        $car = Car::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Ambil path gambar lama sebagai cadangan bawaan
        $imagePath = $car->image;

        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage jika ada file baru yang masuk
            if ($car->image) {
                Storage::disk('public')->delete($car->image);
            }
            // Upload gambar baru dan timpa isi variabel $imagePath
            $imagePath = $request->file('image')->store('cars', 'public');
        }

        // Amankan proses update agar gambar lama tidak hilang saat form edit disimpan
        $car->update([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath, // Memakai gambar baru (jika upload) atau gambar lama (jika kosong)
        ]);

        return redirect()->route('admin.index')->with('success', 'Data mobil berhasil diperbarui!');
    }

    // 6. Proses Hapus Data
    public function destroy($id)
    {
        $car = Car::findOrFail($id);

        // Hapus gambar dari folder storage agar file sampah tidak menumpuk
        if ($car->image) {
            Storage::disk('public')->delete($car->image);
        }

        $car->delete();

        return redirect()->route('admin.index')->with('success', 'Mobil berhasil dihapus!');
    }
}
