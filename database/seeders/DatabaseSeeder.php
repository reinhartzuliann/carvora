<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat atau memperbarui akun admin khusus
        User::updateOrCreate(
            ['name' => 'admin'], // Kunci pencarian berdasarkan nama
            [
                'email' => 'admin@carvora.com', // Tetap diisi email dummy agar MySQL tidak error
                'password' => Hash::make('password'), // Password di-enkripsi menjadi 'password'
                'role' => 'admin', // Dikunci sebagai admin
            ]
        );
    }
}
