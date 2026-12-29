<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pengguna') && !DB::table('pengguna')->where('email', 'superadmin@rootscoffee.com')->exists()) {
            DB::table('pengguna')->insert([
                'nama' => 'Super Admin Roots',
                'email' => 'superadmin@rootscoffee.com',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'status_aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pengguna')) {
            DB::table('pengguna')->where('email', 'superadmin@rootscoffee.com')->delete();
        }
    }
};
