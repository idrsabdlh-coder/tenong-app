<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed data produk untuk development & testing.
     *
     * Strategi seeding:
     * - 8 produk aktif reguler (tanpa masa evaluasi)
     * - 3 produk dalam masa evaluasi (untuk testing Traffic Light & badge US-03)
     * - 2 produk tidak aktif (untuk testing filter di form transaksi)
     *
     * Total: 13 produk
     */
    public function run(): void
    {
        // =====================================================================
        // Produk aktif reguler — tidak dalam masa evaluasi
        // =====================================================================
        Product::factory()->count(8)->create();

        // =====================================================================
        // Produk dalam Masa Evaluasi (≤ 30 hari)
        // Berguna untuk testing badge "Masa Evaluasi" (US-03, Task 3.2)
        // =====================================================================
        Product::factory()->underEvaluation()->count(3)->create();

        // =====================================================================
        // Produk tidak aktif — tidak muncul di form transaksi harian
        // Berguna untuk testing scope Product::active()
        // =====================================================================
        Product::factory()->inactive()->count(2)->create();

        $this->command->info('✅ ProductSeeder: 13 produk berhasil dibuat.');
        $this->command->info('   - 8 produk aktif reguler');
        $this->command->info('   - 3 produk dalam masa evaluasi');
        $this->command->info('   - 2 produk tidak aktif');
    }
}
