<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateAdminUserSeeder extends Seeder
{
    public function run()
    {
        // =========================
        // 1️⃣ Buat atau update user
        // =========================
        $user = User::updateOrCreate(
            ['email' => 'superadmin@gmail.com'], // identifikasi user berdasarkan email
            [
                'name' => 'superadmin',
                'password' => bcrypt('123456'), // password terenkripsi
                'email_verified_at' => now(),   // agar bisa login langsung
            ]
        );

        // =========================
        // 2️⃣ Buat atau ambil role superadmin
        // =========================
        $role = Role::firstOrCreate(['name' => 'superadmin']);

        // =========================
        // 3️⃣ Ambil semua permission dan sync ke role
        // =========================
        $permissions = Permission::all();
        $role->syncPermissions($permissions); // pastikan role punya semua permission

        // =========================
        // 4️⃣ Assign role ke user
        // =========================
        $user->syncRoles(['superadmin']); // sync untuk memastikan hanya role superadmin yang aktif

        // =========================
        // 5️⃣ Reset cache Spatie
        // =========================
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        echo "✅ Superadmin berhasil dibuat/diupdate! Email: superadmin@gmail.com, Password: 123456\n";
    }
}
