<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * 'role' ditambahkan agar bisa diisi via create() / factory()
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     * 'role' tidak perlu di-cast karena enum PHP native tidak digunakan di sini.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // =========================================================================
    // HELPER METHODS — Role Checks
    // Digunakan di Blade: @if(auth()->user()->isPedagang())
    // =========================================================================

    /**
     * Cek apakah user adalah Pedagang (penginput transaksi harian).
     */
    public function isPedagang(): bool
    {
        return $this->role === 'pedagang';
    }

    /**
     * Cek apakah user adalah Produsen (pemilik dashboard analitik).
     */
    public function isProdusen(): bool
    {
        return $this->role === 'produsen';
    }

    // =========================================================================
    // RELATIONSHIPS — ERD: User ||--o{ DailyTransaction & DailySettlement
    // =========================================================================

    /**
     * Seorang pedagang memiliki banyak catatan transaksi harian.
     * ERD: User ||--o{ DailyTransaction : "records"
     */
    public function dailyTransactions(): HasMany
    {
        return $this->hasMany(DailyTransaction::class);
    }

    /**
     * Seorang pedagang memiliki banyak catatan setoran harian.
     * ERD: User ||--o{ DailySettlement : "performs"
     */
    public function dailySettlements(): HasMany
    {
        return $this->hasMany(DailySettlement::class);
    }
}
