<?php

namespace App\Livewire;

use App\Models\DailyTransaction;
use App\Models\DailySettlement;
use App\Services\SettlementService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class DailySettlementForm extends Component
{
    // =========================================================================
    // STATE PROPERTIES
    // =========================================================================

    /** Tanggal setoran — default hari ini */
    public string $date = '';

    /**
     * Array baris setoran, diindeks oleh transaction_id.
     *
     * Struktur per baris:
     * [
     *   'transaction_id'  => int,
     *   'product_name'    => string,
     *   'sold_qty'        => int,
     *   'price'           => int,          // Rp per pcs (dari Product::price)
     *   'expected_amount' => int,          // sold_qty * price (read-only)
     *   'actual_amount'   => int,          // Input dari user (uang disetor per produk)
     *   'debt'            => int,          // expected - actual (piutang per produk)
     * ]
     *
     * Diindeks oleh transaction_id sehingga wire:model bisa menarget per-baris.
     */
    public array $rows = [];

    /** Piutang kumulatif dari setoran hari-hari sebelumnya */
    public float $previousReceivable = 0.0;

    /** Apakah ada data transaksi laku di hari ini? (Jika tidak ada, hide form) */
    public bool $hasTransactions = false;

    /** Mode Edit: True jika sudah pernah disetor di tanggal ini */
    public bool $isEditMode = false;

    public string $successMessage = '';
    public string $errorMessage   = '';

    // =========================================================================
    // LIFECYCLE
    // =========================================================================

    public function mount(): void
    {
        $this->date = now()->toDateString();
        $this->loadDataForDate();
    }

    // =========================================================================
    // INTERNAL HELPERS
    // =========================================================================

    /**
     * Ambil data transaksi hari ini dan setoran hari ini jika ada.
     */
    private function loadDataForDate(): void
    {
        $this->loadPreviousReceivable();

        $transactions = DailyTransaction::with('product')
            ->where('user_id', auth()->id())
            ->whereDate('date', $this->date)
            ->where('sold_qty', '>', 0) // hanya produk yang ada penjualan
            ->get()
            ->sortBy('product.name');

        $this->hasTransactions = $transactions->isNotEmpty();
        $this->rows = [];

        foreach ($transactions as $t) {
            $price           = $t->product?->price ?? 0;
            $expectedAmount  = $t->sold_qty * $price;
            $actualAmount    = $t->actual_amount ?? 0;

            $this->rows[$t->id] = [
                'transaction_id'  => $t->id,
                'product_name'    => $t->product?->name ?? '(Produk Dihapus)',
                'deposited_qty'   => $t->deposited_qty, // Kolom TITIP
                'sold_qty'        => $t->sold_qty,
                'price'           => $price,
                'expected_amount' => $expectedAmount,
                'actual_amount'   => $actualAmount,
                'debt'            => max(0, $expectedAmount - $actualAmount),
            ];
        }

        // Cek apakah sudah disetor
        $settlement = DailySettlement::where('user_id', auth()->id())
            ->whereDate('date', $this->date)
            ->first();

        $this->isEditMode = $settlement ? true : false;
    }

    /**
     * Ambil saldo piutang kumulatif dari setoran hari-hari sebelumnya.
     * PRD: "saldo piutang berakumulasi dan terbawa ke laporan hari berikutnya"
     */
    private function loadPreviousReceivable(): void
    {
        $lastSettlement = DailySettlement::where('user_id', auth()->id())
            ->where('date', '<', $this->date)
            ->orderBy('date', 'desc')
            ->first();

        $this->previousReceivable = $lastSettlement
            ? (float) $lastSettlement->receivable_balance
            : 0.0;
    }

    /**
     * Hitung ulang debt (piutang) satu baris produk.
     * debt = expected_amount - actual_amount (min 0)
     */
    private function recalculateRow(int $transactionId): void
    {
        if (!isset($this->rows[$transactionId])) {
            return;
        }

        $row = $this->rows[$transactionId];
        $row['actual_amount'] = (int) preg_replace('/[^0-9]/', '', $row['actual_amount'] ?? 0);
        $row['debt'] = max(0, $row['expected_amount'] - $row['actual_amount']);
        $this->rows[$transactionId] = $row;
    }

    // =========================================================================
    // COMPUTED GETTERS (dipanggil di Blade via $this->xxx)
    // =========================================================================

    /** Total tagihan = jumlah semua expected_amount */
    public function getTotalExpectedProperty(): int
    {
        return (int) collect($this->rows)->sum('expected_amount');
    }

    /** Total uang yang disetor (semua produk) */
    public function getTotalActualProperty(): int
    {
        return (int) collect($this->rows)->sum('actual_amount');
    }

    /** Total piutang hari ini = total expected - total actual */
    public function getTotalDebtTodayProperty(): int
    {
        return max(0, $this->totalExpected - $this->totalActual);
    }

    /** Total piutang kumulatif = piutang hari ini + piutang terbawa */
    public function getCumulativeDebtProperty(): float
    {
        return $this->previousReceivable + $this->totalDebtToday;
    }

    // =========================================================================
    // REACTIVE HOOK
    // =========================================================================

    /**
     * Hook universal Livewire 3 — dipanggil setiap ada perubahan property.
     * Mendeteksi perubahan pada nested array rows.*.actual_amount
     * dan memicu kalkulasi ulang debt untuk baris yang bersangkutan.
     */
    public function updated($property, $value): void
    {
        // Tangkap perubahan pada rows.<id>.actual_amount
        if (str_starts_with($property, 'rows.')) {
            $parts = explode('.', $property);
            $transactionId = (int) ($parts[1] ?? 0);
            if ($transactionId > 0) {
                $this->recalculateRow($transactionId);
            }
        }
    }

    /** Hook Livewire: dipanggil saat tanggal diubah */
    public function updatedDate($value): void
    {
        $this->loadDataForDate();
        $this->successMessage = '';
        $this->errorMessage   = '';
    }

    // =========================================================================
    // ACTIONS
    // =========================================================================

    /**
     * Simpan data setoran harian via SettlementService.
     *
     * Logika:
     * - total_amount = total uang yang benar-benar disetor (semua produk)
     * - receivable_balance (kumulatif) = piutang terbawa + piutang hari ini
     *
     * Menggunakan DB::transaction() agar atomik.
     */
    public function submit(): void
    {
        $this->successMessage = '';
        $this->errorMessage   = '';

        // Guard: tidak ada transaksi hari ini
        if (empty($this->rows)) {
            $this->errorMessage = 'Belum ada transaksi yang tercatat untuk hari ini. Isi form transaksi terlebih dahulu.';
            return;
        }

        try {
            $normalizedDate = \Carbon\Carbon::parse($this->date)->startOfDay()->toDateTimeString();

            $settlement = \Illuminate\Support\Facades\DB::transaction(function () use ($normalizedDate) {
                // Update uang disetor per produk ke daily_transactions
                foreach ($this->rows as $txId => $row) {
                    \App\Models\DailyTransaction::where('id', $txId)
                        ->where('user_id', auth()->id())
                        ->update(['actual_amount' => (int) ($row['actual_amount'] ?? 0)]);
                }

                // Simpan atau Perbarui Daily Settlement
                return DailySettlement::updateOrCreate(
                    [
                        'user_id' => auth()->id(), 
                        'date'    => $normalizedDate
                    ],
                    [
                        'total_amount'       => (float) $this->totalActual,
                        'receivable_balance' => (float) $this->cumulativeDebt,
                    ]
                );
            });

            // Catat sebagai settled (sekarang masuk Edit Mode)
            $this->isEditMode = true;

            $tanggal = Carbon::parse($this->date)->translatedFormat('d M Y');
            $this->successMessage = "✅ Setoran {$tanggal} berhasil " . ($this->isEditMode ? 'diperbarui' : 'dicatat') . ". Total disetor: Rp "
                . number_format($this->totalActual, 0, ',', '.')
                . ' · Piutang kumulatif: Rp '
                . number_format($settlement->receivable_balance, 0, ',', '.');

        } catch (ValidationException $e) {
            $messages = collect($e->errors())->flatten();
            $this->errorMessage = $messages->first() ?? 'Validasi gagal.';

        } catch (\Throwable $e) {
            $this->errorMessage = 'Detail Error: ' . $e->getMessage();
            logger()->error('DailySettlementForm::submit() error', [
                'user_id' => auth()->id(),
                'date'    => $this->date,
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
        }
    }

    // =========================================================================
    // RENDER
    // =========================================================================

    public function render()
    {
        $totalExpected  = (int) collect($this->rows)->sum('expected_amount');
        $totalActual    = (int) collect($this->rows)->sum(fn($r) => (int) ($r['actual_amount'] ?? 0));
        $totalDebtToday = max(0, $totalExpected - $totalActual);
        $cumulativeDebt = $this->previousReceivable + $totalDebtToday;

        return view('livewire.daily-settlement-form', [
            'totalExpected'  => $totalExpected,
            'totalActual'    => $totalActual,
            'totalDebtToday' => $totalDebtToday,
            'cumulativeDebt' => $cumulativeDebt,
        ]);
    }
}
