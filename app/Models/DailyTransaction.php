<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyTransaction extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi via Mass Assignment.
     *
     * CATATAN PENTING:
     * 'remaining_qty' disertakan di $fillable karena dihitung oleh
     * DailyTransactionService lalu disimpan via create()/update().
     * Field ini READONLY di antarmuka pengguna (PRD Section 9).
     *
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'user_id',
        'date',
        'deposited_qty',
        'sold_qty',
        'remaining_qty',
        'actual_amount',
    ];

    /**
     * Casting tipe data kolom.
     * 'date' di-cast ke Carbon agar bisa di-compare & diformat dengan mudah.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date'           => 'date',
            'deposited_qty'  => 'integer',
            'sold_qty'       => 'integer',
            'remaining_qty'  => 'integer',
            'actual_amount'  => 'integer',
        ];
    }

    // =========================================================================
    // HELPER METHODS — Business Logic (PRD Section 9, Aturan Bisnis #1)
    // =========================================================================

    /**
     * Hitung remaining_qty secara on-the-fly (tanpa menyentuh DB).
     * Rumus: remaining_qty = deposited_qty - sold_qty
     *
     * Digunakan oleh DailyTransactionService sebelum menyimpan ke DB.
     * Juga bisa digunakan di Livewire computed property untuk preview real-time.
     */
    public function calculateRemainingQty(): int
    {
        return $this->deposited_qty - $this->sold_qty;
    }

    // =========================================================================
    // RELATIONSHIPS — ERD: DailyTransaction belongs to User & Product
    // =========================================================================

    /**
     * Setiap transaksi harian dimiliki oleh satu pedagang (User).
     * ERD: User ||--o{ DailyTransaction : "records"
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Setiap transaksi harian merujuk pada satu produk.
     * ERD: Product ||--o{ DailyTransaction : "belongs to"
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
