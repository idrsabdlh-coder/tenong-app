<?php

namespace App\Services;

use App\Models\DailyTransaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DailyTransactionService
{
    // =========================================================================
    // PUBLIC API
    // =========================================================================

    /**
     * Proses dan simpan seluruh baris transaksi dalam satu DB transaction.
     *
     * PRD Section 7: Seluruh logika bisnis wajib berada di dalam Services/.
     * PRD Aturan #3: Sistem menganut 1 record transaksi per (product_id + date).
     *               Menggunakan updateOrCreate untuk menangani kasus upsert
     *               jika pedagang menyimpan ulang data hari yang sama.
     *
     * @param string $date    Tanggal transaksi (format: Y-m-d)
     * @param int    $userId  ID pedagang yang sedang login
     * @param array  $rows    Array baris dari Livewire $rows (hanya yang filled)
     *
     * @return Collection<DailyTransaction> Koleksi record yang berhasil disimpan
     *
     * @throws ValidationException  Jika ada pelanggaran aturan bisnis
     * @throws \Throwable           Jika DB transaction gagal (rollback otomatis)
     */
    public function processBatchTransactions(
        string $date,
        int    $userId,
        array  $rows
    ): Collection {

        // ── Langkah 1: Filter hanya baris yang diisi (deposited_qty > 0) ──────
        $filledRows = collect($rows)->filter(fn ($r) => ($r['deposited_qty'] ?? 0) > 0);

        // ── Langkah 2: Validasi server-side keseluruhan batch ─────────────────
        $this->validateBatch($filledRows, $date);

        // ── Langkah 3: Simpan dalam satu DB transaction ───────────────────────
        // Jika SATU baris gagal, SEMUA di-rollback (integritas data terjamin)
        $saved = DB::transaction(function () use ($filledRows, $date, $userId) {
            return $filledRows->map(function (array $row) use ($date, $userId) {
                return $this->upsertRow($row, $date, $userId);
            });
        });

        return $saved;
    }

    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================

    /**
     * Validasi server-side untuk seluruh batch sebelum menyentuh DB.
     *
     * Semua aturan bisnis dari PRD Section 9 divalidasi di sini.
     * Melempar ValidationException agar bisa ditangkap oleh Livewire
     * dan ditampilkan sebagai pesan error di UI.
     *
     * @param Collection $rows Baris yang sudah difilter (deposited_qty > 0)
     * @param string     $date Tanggal transaksi
     *
     * @throws ValidationException
     */
    private function validateBatch(Collection $rows, string $date): void
    {
        // ── Validasi 1: Batch tidak boleh kosong ──────────────────────────────
        if ($rows->isEmpty()) {
            throw ValidationException::withMessages([
                'rows' => 'Minimal satu produk harus memiliki Jumlah Titip lebih dari 0.',
            ]);
        }

        // ── Validasi 2: Tanggal tidak boleh di masa depan ─────────────────────
        if ($date > now()->format('Y-m-d')) {
            throw ValidationException::withMessages([
                'date' => 'Tanggal transaksi tidak boleh di masa depan.',
            ]);
        }

        // ── Validasi 3: PRD Aturan Bisnis #2 — sold_qty ≤ deposited_qty ──────
        // Dicek di setiap baris untuk memberikan pesan error yang spesifik
        foreach ($rows as $row) {
            $depositedQty = (int) ($row['deposited_qty'] ?? 0);
            $soldQty      = (int) ($row['sold_qty']      ?? 0);
            $name         = $row['name'] ?? "Product #{$row['product_id']}";

            if ($soldQty > $depositedQty) {
                throw ValidationException::withMessages([
                    "rows.{$row['product_id']}.sold_qty" =>
                        "Jumlah Laku untuk \"{$name}\" ({$soldQty}) " .
                        "tidak boleh melebihi Jumlah Titip ({$depositedQty}).",
                ]);
            }

            // ── Validasi 4: Qty tidak boleh negatif ───────────────────────────
            if ($depositedQty < 0 || $soldQty < 0) {
                throw ValidationException::withMessages([
                    "rows.{$row['product_id']}.deposited_qty" =>
                        "Jumlah untuk \"{$name}\" tidak boleh negatif.",
                ]);
            }
        }
    }

    /**
     * Simpan atau update satu baris transaksi ke database.
     *
     * PRD Aturan #3: Unique constraint (product_id + date).
     * Menggunakan updateOrCreate agar:
     * - Jika pedagang input ulang hari yang sama → UPDATE (bukan duplikat)
     * - Jika belum ada record → INSERT baru
     *
     * PRD Aturan #1: remaining_qty = deposited_qty - sold_qty.
     * Dihitung di sini (Service layer), BUKAN di UI atau Controller.
     *
     * @param array  $row    Satu baris dari $rows array Livewire
     * @param string $date   Tanggal transaksi
     * @param int    $userId ID pedagang
     *
     * @return DailyTransaction
     */
    private function upsertRow(array $row, string $date, int $userId): DailyTransaction
    {
        $depositedQty = (int) $row['deposited_qty'];
        $soldQty      = (int) $row['sold_qty'];

        // PRD Aturan Bisnis #1: remaining_qty dihitung oleh Service, bukan UI
        $remainingQty = $depositedQty - $soldQty;

        // Cari transaksi yang sudah ada untuk produk & tanggal ini
        // SQLite menyimpan format datetime penuh, kita periksa tanggal saja (Y-m-d)
        $existing = DailyTransaction::where('product_id', $row['product_id'])
            ->whereDate('date', clone \Illuminate\Support\Carbon::parse($date))
            ->first();

        if ($existing) {
            // Update jika ada
            $existing->update([
                'user_id'       => $userId,
                'deposited_qty' => $depositedQty,
                'sold_qty'      => $soldQty,
                'remaining_qty' => $remainingQty,
            ]);
            return $existing;
        }

        // Buat baru jika belum ada
        return DailyTransaction::create([
            'product_id'    => (int) $row['product_id'],
            'user_id'       => $userId,
            'date'          => clone \Illuminate\Support\Carbon::parse($date),
            'deposited_qty' => $depositedQty,
            'sold_qty'      => $soldQty,
            'remaining_qty' => $remainingQty,
        ]);
    }
}
