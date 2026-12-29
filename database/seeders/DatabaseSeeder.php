<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna Awal (4 Role)
        Pengguna::create([
            'nama' => 'Super Admin Roots',
            'email' => 'superadmin@rootscoffee.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'status_aktif' => true,
        ]);

        Pengguna::create([
            'nama' => 'Wisnu Aji Nugroho',
            'email' => 'admin@rootscoffee.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status_aktif' => true,
        ]);

        Pengguna::create([
            'nama' => 'Irfan Setiawan',
            'email' => 'owner@rootscoffee.com',
            'password' => Hash::make('password123'),
            'role' => 'owner',
            'status_aktif' => true,
        ]);

        Pengguna::create([
            'nama' => 'M. Rasya Aulia',
            'email' => 'kasir@rootscoffee.com',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
            'status_aktif' => true,
        ]);

        // 2. Data Kategori & Menu Contoh
        $coffee = Kategori::create(['nama_kategori' => 'Coffee']);
        $nonCoffee = Kategori::create(['nama_kategori' => 'Non-Coffee']);

        Menu::create([
            'id_kategori' => $coffee->id_kategori,
            'nama_menu' => 'Kopi Susu Gula Aren',
            'harga' => 18000,
            'status_aktif' => true,
        ]);

        Menu::create([
            'id_kategori' => $nonCoffee->id_kategori,
            'nama_menu' => 'Matcha Latte',
            'harga' => 22000,
            'status_aktif' => true,
        ]);
    }
}