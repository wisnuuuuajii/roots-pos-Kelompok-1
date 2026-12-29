<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pengguna') && in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement("ALTER TABLE pengguna MODIFY COLUMN role ENUM('super_admin', 'admin', 'owner', 'kasir') NOT NULL DEFAULT 'kasir'");
        }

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

            if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
                DB::statement("UPDATE pengguna SET role = 'admin' WHERE role = 'super_admin'");
                DB::statement("ALTER TABLE pengguna MODIFY COLUMN role ENUM('admin', 'owner', 'kasir') NOT NULL DEFAULT 'kasir'");
            }
        }
    }
};
