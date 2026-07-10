<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Membuat tabel 'daily_settlements' untuk pencatatan setoran harian & piutang.
     *
     * Aturan Bisnis Kritis (PRD.md Section 9):
     * 1. receivable_balance bersifat KUMULATIF — saldo terbawa ke hari berikutnya
     * 2. receivable_balance TIDAK BOLEH dibulatkan sepihak (Buku Besar Piutang)
     * 3. UNIQUE CONSTRAINT pada user_id + date (1 pedagang = 1 setoran per hari)
     * 4. Data bersifat IMMUTABLE setelah dicatat (PRD Section 6: Immutable Piutang Ledger)
     *
     * Sumber: ERD.md (DailySettlement entity), PRD.md Section 6 & 9
     */
    public function up(): void
    {
        Schema::create('daily_settlements', function (Blueprint $table) {
            // Primary Key — bigint auto-increment (sesuai ERD: bigint id PK)
            $table->id();

            // Foreign Key ke tabel users — pedagang yang melakukan setoran
            // ERD: bigint user_id FK
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Tanggal setoran harian (ERD: date date)
            $table->date('date');

            // Total uang yang disetor pedagang pada hari ini
            // ERD: decimal total_amount
            // Menggunakan DECIMAL(12,2) untuk presisi keuangan (bukan FLOAT)
            // max 12 digit total, 2 digit di belakang koma (format: Rp 9,999,999,999.99)
            $table->decimal('total_amount', 12, 2)->default(0.00);

            // Saldo piutang kumulatif (Buku Besar Piutang)
            // ERD: decimal receivable_balance "cumulative piutang"
            // PRD: "saldo piutang berakumulasi dan terbawa ke laporan hari berikutnya"
            // Menggunakan DECIMAL(12,2) — TIDAK BOLEH dibulatkan (PRD Aturan Bisnis #4)
            // Dihitung oleh SettlementService (bukan di DB trigger)
            $table->decimal('receivable_balance', 12, 2)->default(0.00);

            // Timestamps: created_at dan updated_at
            // ERD mendefinisikan created_at; updated_at kita tambahkan untuk konsistensi
            // PENTING: Sesuai prinsip Immutable Ledger, record ini seharusnya tidak diupdate
            $table->timestamps();

            // === UNIQUE COMPOSITE INDEX ===
            // 1 pedagang (user) hanya bisa melakukan 1 setoran per hari
            // Konsisten dengan aturan pada daily_transactions (todo.md Task 1.2)
            $table->unique(['user_id', 'date'], 'unique_user_settlement_per_day');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_settlements');
    }
};
