<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailySettlement extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi via Mass Assignment.
     *
     * CATATAN PENTING (PRD Section 6 — Immutable Piutang Ledger):
     * Setelah record dibuat, idealnya tidak ada update. Operasi UPDATE pada
     * tabel ini harus diblokir di layer Service, bukan di level DB.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'date',
        'total_amount',
        'receivable_balance',
    ];

    /**
     * Casting tipe data kolom.
     * 'total_amount' dan 'receivable_balance' di-cast ke 'decimal:2'
     * agar presisi keuangan terjaga dan tidak ada floating-point error.
     * (PRD Aturan Bisnis #4: "tidak boleh dibulatkan sepihak")
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date'                => 'date',
            'total_amount'        => 'decimal:2',
            'receivable_balance'  => 'decimal:2',
        ];
    }

    // =========================================================================
    // RELATIONSHIPS — ERD: DailySettlement belongs to User
    // =========================================================================

    /**
     * Setiap setoran harian dimiliki oleh satu pedagang (User).
     * ERD: User ||--o{ DailySettlement : "performs"
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
