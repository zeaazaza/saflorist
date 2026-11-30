<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Admin Saflorist',
            'email'    => 'admin@saflorist.test',
            'phone'    => '081234567890',
            'address'  => 'Kediri, Jawa Timur',
            'role'     => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // Pelanggan
        User::create([
            'name'     => 'Tok Dalang',
            'email'    => 'tokdalang@saflorist.test',
            'phone'    => '081111111111',
            'address'  => 'Jl. Mawar No. 1, Kediri',
            'role'     => 'pelanggan',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name'     => 'Emly',
            'email'    => 'emly@saflorist.test',
            'phone'    => '082222222222',
            'address'  => 'Jl. Melati No. 2, Kediri',
            'role'     => 'pelanggan',
            'password' => Hash::make('password123'),
        ]);
    }
}