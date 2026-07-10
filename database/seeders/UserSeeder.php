<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed akun-akun pengguna untuk development & testing.
     *
     * Akun yang dibuat:
     * 1. Pedagang (role: pedagang) — untuk testing input transaksi harian
     * 2. Produsen (role: produsen)  — untuk testing dashboard analitik
     *
     * Password semua akun: "password" (untuk kemudahan testing)
     */
    public function run(): void
    {
        // =====================================================================
        // Akun Pedagang — Penginput transaksi harian
        // Kredensial: pedagang@tenong.id / password
        // =====================================================================
        User::factory()->pedagang()->create([
            'name'  => 'Siti Rahayu',
            'email' => 'pedagang@tenong.id',
        ]);

        // =====================================================================
        // Akun Produsen — Pemilik dashboard analitik & monitor kuota
        // Kredensial: produsen@tenong.id / password
        // =====================================================================
        User::factory()->produsen()->create([
            'name'  => 'Budi Santoso',
            'email' => 'produsen@tenong.id',
        ]);

        // =====================================================================
        // Tambahan: 3 akun pedagang random via Faker (untuk edge-case testing)
        // =====================================================================
        User::factory()->pedagang()->count(3)->create();

        $this->command->info('✅ UserSeeder: 5 akun berhasil dibuat.');
        $this->command->info('   📧 pedagang@tenong.id  | password: password');
        $this->command->info('   📧 produsen@tenong.id  | password: password');
    }
}
