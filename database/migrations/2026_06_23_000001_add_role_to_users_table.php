<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan kolom 'role' enum ke tabel users yang sudah ada.
     * Role: 'pedagang' (input harian) | 'produsen' (dashboard analitik)
     *
     * Sumber: ERD.md (User.role = enum "pedagang, produsen")
     *         PRD.md Section 3 (Persona Pengguna)
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ditambahkan setelah kolom 'email' sesuai urutan ERD
            // Default 'pedagang' karena mayoritas user adalah pedagang harian
            $table->enum('role', ['pedagang', 'produsen'])
                  ->default('pedagang')
                  ->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
