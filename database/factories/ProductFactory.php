<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Daftar produk snack/krupuk khas Fajar Snack untuk data yang realistis.
     * Menggunakan data semi-realistis agar lebih berguna saat demo/testing.
     */
    private array $productNames = [
        'Krupuk Udang Besar',
        'Krupuk Udang Kecil',
        'Stick Keju 100gr',
        'Stick Keju 250gr',
        'Makaroni Goreng Pedas',
        'Makaroni Goreng Original',
        'Keripik Pisang Coklat',
        'Keripik Pisang Keju',
        'Keripik Tempe Balado',
        'Keripik Tempe Original',
        'Biscuit Kelapa Muda',
        'Roti Kering Wijen',
        'Kacang Bawang Goreng',
        'Emping Melinjo Pedas',
        'Emping Melinjo Original',
    ];

    /**
     * Kategori produk Fajar Snack.
     */
    private array $categories = [
        'krupuk',
        'stick',
        'keripik',
        'makaroni',
        'kacang',
        'biscuit',
        'emping',
    ];

    /**
     * Define the model's default state.
     * Secara default: produk aktif, tanpa masa evaluasi.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'                  => $this->faker->unique()->randomElement($this->productNames),
            'category'              => $this->faker->randomElement($this->categories),
            'status'                => 'active',
            'evaluation_start_date' => null,
        ];
    }

    /**
     * State: Produk dalam Masa Evaluasi (≤ 30 hari sejak mulai).
     * Berguna untuk testing fitur Traffic Light Evaluasi (Task 3.2 / US-03).
     * Penggunaan: Product::factory()->underEvaluation()->create()
     */
    public function underEvaluation(): static
    {
        return $this->state(fn (array $attributes) => [
            // Tanggal evaluasi antara 1–25 hari yang lalu (masih dalam 30 hari)
            'evaluation_start_date' => now()->subDays($this->faker->numberBetween(1, 25)),
        ]);
    }

    /**
     * State: Produk dengan status inactive (dihentikan).
     * Berguna untuk testing filter produk aktif di form transaksi.
     * Penggunaan: Product::factory()->inactive()->create()
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}
