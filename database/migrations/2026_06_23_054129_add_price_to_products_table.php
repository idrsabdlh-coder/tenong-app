<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom price (Harga Satuan) pada tabel products.
     *
     * Menggunakan unsignedInteger karena harga tidak bisa negatif dan
     * dalam satuan Rupiah tanpa desimal (pecahan sen tidak digunakan).
     * Default 0 agar produk lama tidak error saat di-query.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Ditempatkan setelah kolom 'category' agar urutan kolom logis
            $table->unsignedInteger('price')->default(0)->after('category')
                  ->comment('Harga satuan produk per pcs dalam Rupiah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('price');
        });
    }
};
