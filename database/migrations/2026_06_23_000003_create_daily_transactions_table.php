<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Membuat tabel 'daily_transactions' untuk pencatatan titipan harian.
     *
     * Aturan Bisnis Kritis (PRD.md Section 9):
     * 1. remaining_qty = deposited_qty - sold_qty (kalkulasi di Service layer, bukan DB)
     * 2. sold_qty TIDAK BOLEH melebihi deposited_qty (validasi di Form Request)
     * 3. UNIQUE CONSTRAINT pada product_id + date (1 produk = 1 record per hari)
     *
     * Sumber: ERD.md (DailyTransaction entity), todo.md Task 1.2
     */
    public function up(): void
    {
        Schema::create('daily_transactions', function (Blueprint $table) {
            // Primary Key — bigint auto-increment (sesuai ERD: bigint id PK)
            $table->id();

            // Foreign Key ke tabel products (ERD: bigint product_id FK)
            // cascadeOnDelete: jika produk dihapus, transaksinya ikut terhapus
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->cascadeOnDelete();

            // Foreign Key ke tabel users — pedagang yang menginput (ERD: bigint user_id FK)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Tanggal transaksi harian (bukan timestamp, cukup DATE)
            // Sesuai ERD: date date
            $table->date('date');

            // Jumlah barang yang dititipkan oleh produsen (Titipan)
            // ERD: int deposited_qty "titipan"
            // Harus >= 0, tidak bisa negatif
            $table->unsignedInteger('deposited_qty');

            // Jumlah barang yang laku terjual (Laku)
            // ERD: int sold_qty "laku"
            // Validasi: sold_qty <= deposited_qty dilakukan di DailyTransactionRequest
            $table->unsignedInteger('sold_qty')->default(0);

            // Jumlah sisa barang (Sisa = Titipan - Laku)
            // ERD: int remaining_qty "sisa (auto-calculated)"
            // PRD: Field ini READONLY di UI, dihitung oleh DailyTransactionService
            // Disimpan di DB untuk query & laporan historis yang cepat
            $table->unsignedInteger('remaining_qty');

            // Timestamps standar Laravel
            $table->timestamps();

            // === UNIQUE COMPOSITE INDEX ===
            // PRD Section 9, Aturan Bisnis #3:
            // "1 produk hanya memiliki 1 record transaksi per hari"
            // Ini mencegah duplikasi input untuk produk yang sama di hari yang sama
            $table->unique(['product_id', 'date'], 'unique_product_per_day');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_transactions');
    }
};
