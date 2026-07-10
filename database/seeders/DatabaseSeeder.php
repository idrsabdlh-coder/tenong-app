<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Urutan pemanggilan PENTING:
     * 1. UserSeeder  — harus dijalankan PERTAMA karena DailyTransaction & DailySettlement
     *                  membutuhkan user_id sebagai foreign key.
     * 2. ProductSeeder — harus dijalankan SEBELUM DailyTransactionSeeder (fase berikutnya)
     *                    karena daily_transactions membutuhkan product_id.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
