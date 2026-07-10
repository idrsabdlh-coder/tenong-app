<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Membuat tabel 'products' sebagai master data produk.
     *
     * Sumber: ERD.md (Product entity)
     *         PRD.md Section 9 (Spesifikasi Data)
     *         todo.md Task 1.2
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            // Primary Key — bigint auto-increment (sesuai ERD: bigint id PK)
            $table->id();

            // Nama produk, wajib diisi (NOT NULL)
            // Contoh: "Krupuk Udang Besar", "Stick Keju 250gr"
            $table->string('name');

            // Kategori produk untuk pengelompokan di dashboard
            // Contoh: "krupuk", "camilan", "stick"
            // Nullable sesuai ERD yang tidak mendefinisikan constraint NOT NULL eksplisit
            $table->string('category')->nullable();

            // Status produk: active (tersedia) | inactive (dihentikan)
            // Sesuai ERD: enum status "active, inactive"
            // Default 'active' karena produk baru selalu aktif saat pertama dibuat
            $table->enum('status', ['active', 'inactive'])->default('active');

            // Tanggal mulai masa evaluasi 30 hari (PRD.md Aturan US-03)
            // Nullable: hanya diisi jika produk sedang dalam masa evaluasi
            // PRD Section 9: "Masa Evaluasi" = 30 hari kalender sejak tanggal ini
            $table->date('evaluation_start_date')->nullable();

            // Timestamps: created_at dan updated_at
            // ERD hanya mendefinisikan created_at, tapi kita ikutkan updated_at
            // untuk keperluan audit trail dan Eloquent convention
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
