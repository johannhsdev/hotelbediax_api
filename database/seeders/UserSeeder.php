<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminName     = env('SEED_ADMIN_NAME', 'Admin');
        $adminEmail    = env('SEED_ADMIN_EMAIL', 'admin@admin.com');
        $adminPassword = env('SEED_ADMIN_PASSWORD', '12345678');

        // Crea o actualiza por email (no duplica)
        $user = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => $adminName,
                'password' => Hash::make($adminPassword),
            ]
        );

        // Si tu sistema maneja roles por columna (ajusta si aplica)
        // $user->update(['role' => 'admin']);

        $this->command?->info("✅ Admin seed OK: {$user->email} (ID: {$user->id})");
    }
}
