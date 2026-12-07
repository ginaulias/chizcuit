<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password SELALU di-hash, jangan pernah simpan teks polos.
        User::create([
            'name' => 'Aulia',
            'email' => 'pelanggan@chizcuit.com',
            'password' => Hash::make('pelanggan123'),
            'phone' => '081234567890',
            'role' => 'pelanggan',
        ]);

        User::create([
            'name' => 'Admin ChizCuit',
            'email' => 'admin@chizcuit.com',
            'password' => Hash::make('admin123'),
            'phone' => '081234567891',
            'role' => 'admin',
        ]);
    }
}
