<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi via Mass Assignment (create / update).
     * Semua kolom non-PK dan non-timestamp harus terdaftar di sini.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'category',
        'price',
        'status',
        'evaluation_start_date',
    ];

    /**
     * Casting tipe data kolom.
     * 'evaluation_start_date' di-cast ke Carbon\Carbon agar bisa
     * memanggil ->diffInDays() untuk logika Traffic Light Evaluasi (Task 3.2).
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price'                 => 'integer',
            'evaluation_start_date' => 'date',
        ];
    }

    // =========================================================================
    // SCOPES — Query Helper
    // =========================================================================

    /**
     * Scope untuk mengambil hanya produk yang aktif.
     * Digunakan di form transaksi harian (hanya produk aktif yang ditampilkan).
     * Penggunaan: Product::active()->get()
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // =========================================================================
    // HELPER METHODS — Business Logic (PRD Task 3.2 & US-03)
    // =========================================================================

    /**
     * Cek apakah produk sedang dalam Masa Evaluasi (≤ 30 hari).
     * PRD Section 9: "Masa Evaluasi = periode pengamatan 30 hari kalender
     * sejak evaluation_start_date"
     *
     * Digunakan di Blade/Livewire untuk menampilkan badge "Masa Evaluasi".
     */
    public function isInEvaluationPeriod(): bool
    {
        if (is_null($this->evaluation_start_date)) {
            return false;
        }

        return $this->evaluation_start_date->diffInDays(now()) <= 30;
    }

    /**
     * Cek apakah produk aktif.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Hitung Sell-Through Ratio secara aman (hindari division by zero).
     * Menggunakan total_titip & total_sold yang di-load via withSum() di query.
     * Nilai: 0.0 – 100.0 (persentase)
     */
    public function getSellThroughRatioAttribute(): float
    {
        $titip = (int) ($this->total_titip ?? 0);
        $sold  = (int) ($this->total_sold  ?? 0);

        if ($titip <= 0) return 0.0;

        return round(($sold / $titip) * 100, 1);
    }

    /**
     * Traffic Light Status berdasarkan sell-through ratio.
     * 'green'  = rasio >= 70%  (Bagus)
     * 'yellow' = rasio 40–69%  (Perhatian)
     * 'red'    = rasio < 40%   (Kritis)
     */
    public function getTrafficLightStatusAttribute(): string
    {
        $ratio = $this->sell_through_ratio;

        return match (true) {
            $ratio >= 70 => 'green',
            $ratio >= 40 => 'yellow',
            default      => 'red',
        };
    }

    /**
     * True jika produk sedang dalam Masa Evaluasi (≤ 30 hari dari evaluation_start_date).
     * Digunakan sebagai accessor agar bisa dipanggil via $product->is_under_evaluation.
     */
    public function getIsUnderEvaluationAttribute(): bool
    {
        return $this->isInEvaluationPeriod();
    }

    // =========================================================================
    // RELATIONSHIPS — ERD: Product ||--o{ DailyTransaction & QuotaHistory
    // =========================================================================

    /**
     * Satu produk memiliki banyak catatan transaksi harian.
     * ERD: Product ||--o{ DailyTransaction : "belongs to"
     */
    public function dailyTransactions(): HasMany
    {
        return $this->hasMany(DailyTransaction::class);
    }

    /**
     * Satu produk memiliki banyak riwayat kuota.
     * ERD: Product ||--o{ QuotaHistory : "belongs to"
     * (Model QuotaHistory akan dibuat pada fase selanjutnya jika diperlukan)
     */
    public function quotaHistories(): HasMany
    {
        return $this->hasMany(QuotaHistory::class);
    }
}
