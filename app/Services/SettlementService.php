<?php

namespace App\Services;

use App\Models\DailySettlement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SettlementService
{
    /**
     * Proses dan simpan data setoran harian secara atomik.
     *
     * PRD Section 9, Aturan Bisnis Kritis:
     * - receivable_balance bersifat KUMULATIF (terbawa dari hari sebelumnya)
     * - receivable_balance TIDAK BOLEH dibulatkan sepihak
     * - Unique constraint: user_id + date (1 pedagang = 1 setoran per hari)
     * - Data bersifat IMMUTABLE setelah dicatat
     *
     * @param  int    $userId             ID pedagang yang sedang login
     * @param  string $date               Tanggal setoran (YYYY-MM-DD)
     * @param  float  $totalAmount        Uang tunai yang disetor pedagang
     * @param  float  $totalBilling       Total tagihan berdasarkan unit laku
     * @param  float  $previousReceivable Saldo piutang kumulatif dari hari-hari sebelumnya
     * @return DailySettlement
     *
     * @throws ValidationException jika validasi bisnis gagal
     */
    public function processSettlement(
        int    $userId,
        string $date,
        float  $totalAmount,
        float  $totalBilling,
        float  $previousReceivable,
        array  $rows = [],
    ): DailySettlement {

        // ── Validasi Bisnis ──────────────────────────────────────────────────
        $this->validateSettlement($userId, $date, $totalAmount);

        // ── Hitung piutang ───────────────────────────────────────────────────
        // payable_today = total tagihan - uang yang benar-benar disetor
        // Jika disetor lebih dari tagihan, saldo piutang hari ini = 0
        $payableToday = max(0.0, $totalBilling - $totalAmount);

        // receivable_balance kumulatif = piutang lama + piutang baru hari ini
        // PRD Aturan #4: "tidak boleh dibulatkan sepihak"
        $cumulativeReceivable = $previousReceivable + $payableToday;

        // ── Simpan dalam satu transaksi database ─────────────────────────────
        return DB::transaction(function () use (
            $userId,
            $date,
            $totalAmount,
            $cumulativeReceivable,
            $rows,
        ) {
            // Update uang yang disetor untuk masing-masing transaksi
            foreach ($rows as $txId => $row) {
                $actualAmount = (int) ($row['actual_amount'] ?? 0);
                \App\Models\DailyTransaction::where('id', $txId)
                    ->where('user_id', $userId)
                    ->update(['actual_amount' => $actualAmount]);
            }

            return DailySettlement::updateOrCreate(
                ['user_id' => $userId, 'date' => $date],
                [
                    'total_amount'       => round($totalAmount, 2),
                    'receivable_balance' => round($cumulativeReceivable, 2),
                ]
            );
        });
    }

    /**
     * Validasi aturan bisnis sebelum menyimpan setoran.
     *
     * @throws ValidationException
     */
    private function validateSettlement(int $userId, string $date, float $totalAmount): void
    {
        // Uang disetor tidak boleh negatif
        if ($totalAmount < 0) {
            throw ValidationException::withMessages([
                'actual_cash' => 'Jumlah uang yang disetor tidak boleh bernilai negatif.',
            ]);
        }
    }
}
