<?php

namespace App\Livewire;

use App\Models\DailyTransaction;
use App\Models\Product;
use App\Services\DailyTransactionService;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class DailyTransactionForm extends Component
{
    // =========================================================================
    // STATE PROPERTIES
    // Semua properti public di Livewire di-serialize antar request (JSON).
    // JANGAN simpan Service class di sini — class tidak serializable.
    // =========================================================================

    /** Key Bumping: Paksa re-render DOM saat form di-reset */
    public int $resetKey = 0;

    /** Tanggal transaksi — default hari ini, bisa diubah user */
    public string $date = '';

    /** Mode Edit: True jika ada data di DB untuk tanggal yang dipilih */
    public bool $isEditMode = false;

    /**
     * Array baris transaksi, diindeks oleh product_id.
     *
     * Struktur per baris:
     * [
     *   product_id => [
     *     'product_id'    => int,
     *     'name'          => string,
     *     'category'      => string|null,
     *     'deposited_qty' => int,   // Jumlah Titip
     *     'sold_qty'      => int,   // Jumlah Laku
     *     'remaining_qty' => int,   // Sisa (auto-calculated, READONLY di UI)
     *   ]
     * ]
     */
    public array $rows = [];

    /** Feedback messages untuk flash di UI */
    public string $successMessage = '';
    public string $errorMessage   = '';

    // =========================================================================
    // MOUNT — Satu-satunya tempat inisialisasi di Livewire
    //
    // KENAPA TIDAK PAKAI __construct()?
    // Livewire tidak menginisialisasi komponen melalui Laravel IoC container
    // pada siklus hydration (setelah request pertama). Menggunakan __construct()
    // menyebabkan "Too few arguments" karena Livewire memanggil new Component()
    // tanpa argumen saat re-hydrate dari state serialized.
    //
    // SOLUSI: Inject service di mount() (hanya dipanggil sekali saat pertama load)
    // atau resolve fresh dari container langsung di method yang membutuhkannya.
    // =========================================================================

    /**
     * mount() mendukung Dependency Injection Livewire.
     * Dipanggil SEKALI saat komponen pertama kali di-render.
     * Tidak perlu menyimpan $transactionService sebagai property
     * karena mount() hanya untuk inisialisasi state awal.
     */
    public function mount(): void
    {
        $this->date = now()->format('Y-m-d');
        $this->initRows();
        $this->loadTransactionsForDate();
    }

    /**
     * Inisialisasi array $rows dari semua produk aktif.
     * Produk diurutkan: kategori dulu, lalu nama.
     */
    private function initRows(): void
    {
        $products = Product::active()->orderBy('name', 'asc')->get();

        $this->rows = [];

        foreach ($products as $product) {
            $this->rows[$product->id] = [
                'product_id'    => $product->id,
                'name'          => $product->name,
                'category'      => $product->category,
                'deposited_qty' => 0,
                'sold_qty'      => 0,
                'remaining_qty' => 0,
            ];
        }
    }

    // =========================================================================
    // REAL-TIME CALCULATION — Livewire lifecycle hook
    //
    // updated() dipanggil OTOMATIS oleh Livewire setiap kali
    // properti berubah dari sisi client (wire:model update).
    //
    // PRD Section 9, Aturan Bisnis #1: remaining_qty = deposited_qty - sold_qty
    // PRD Section 9, Aturan Bisnis #2: sold_qty ≤ deposited_qty (client clamp)
    // =========================================================================

    /**
     * Universal updated hook untuk menangkap perubahan pada nested array.
     */
    public function updated($property, $value): void
    {
        if (str_starts_with($property, 'rows.')) {
            $parts = explode('.', $property);
            $productId = $parts[1] ?? null;
            if ($productId) {
                $this->recalculateRow((int) $productId);
            }
        }
    }

    /**
     * Hook Livewire yang otomatis dipanggil saat public property $date berubah.
     */
    public function updatedDate($value): void
    {
        $this->loadTransactionsForDate();
    }

    /**
     * Mengambil data transaksi dari DB berdasarkan user login & tanggal terpilih.
     * Jika ada, update rows dengan data DB. Jika tidak, setel qty ke 0.
     */
    private function loadTransactionsForDate(): void
    {
        if (empty($this->date)) return;

        $transactions = DailyTransaction::where('user_id', auth()->id())
            ->whereDate('date', \Carbon\Carbon::parse($this->date))
            ->get()
            ->keyBy('product_id');

        $this->isEditMode = $transactions->isNotEmpty();

        foreach ($this->rows as $productId => $row) {
            if ($transactions->has($productId)) {
                $tx = $transactions->get($productId);
                $this->rows[$productId]['deposited_qty'] = $tx->deposited_qty;
                $this->rows[$productId]['sold_qty']      = $tx->sold_qty;
            } else {
                $this->rows[$productId]['deposited_qty'] = 0;
                $this->rows[$productId]['sold_qty']      = 0;
            }
            $this->recalculateRow($productId);
        }
    }


    /**
     * Recalculate rules for a single row
     */
    private function recalculateRow(int $productId): void
    {
        if (!isset($this->rows[$productId])) {
            return;
        }

        $row = $this->rows[$productId]; // Tanpa simbol &

        // Pastikan selalu integer ≥ 0
        $row['deposited_qty'] = max(0, (int) ($row['deposited_qty'] ?? 0));
        $row['sold_qty']      = max(0, (int) ($row['sold_qty']      ?? 0));

        // PRD Aturan #2 — client-side clamp (double-check ada di Service juga)
        if ($row['sold_qty'] > $row['deposited_qty']) {
            $row['sold_qty'] = $row['deposited_qty'];
        }

        // PRD Aturan #1 — kalkulasi otomatis, hasil tampil real-time di UI
        $row['remaining_qty'] = $row['deposited_qty'] - $row['sold_qty'];

        $this->rows[$productId] = $row; // Assign kembali secara eksplisit!
        // Hapus pesan error saat user mulai mengedit
        $this->errorMessage = '';
    }

    // =========================================================================
    // COMPUTED PROPERTIES — Summary totals (dihitung fresh dari $rows)
    // =========================================================================

    public function getTotalDepositedProperty(): int
    {
        return collect($this->rows)->sum('deposited_qty');
    }

    public function getTotalSoldProperty(): int
    {
        return collect($this->rows)->sum('sold_qty');
    }

    public function getTotalRemainingProperty(): int
    {
        return collect($this->rows)->sum('remaining_qty');
    }

    /** Jumlah produk yang sudah diisi (deposited_qty > 0) */
    public function getFilledRowsCountProperty(): int
    {
        return collect($this->rows)->filter(fn ($r) => $r['deposited_qty'] > 0)->count();
    }

    // =========================================================================
    // ACTIONS
    // =========================================================================

    /**
     * Reset semua input quantity ke 0 tanpa reload halaman.
     * Tanggal sengaja TIDAK direset agar user tidak perlu input ulang.
     */
    public function resetForm(): void
    {
        $this->initRows(); // Membangun ulang array dari nol
        $this->loadTransactionsForDate(); // Kembalikan ke nilai DB jika ada (karena tanggal tidak direset)
        $this->resetKey++; // Paksa perubahan key
        $this->successMessage = '';
        $this->errorMessage   = '';
    }

    /**
     * Submit batch transaksi ke database via DailyTransactionService.
     *
     * POLA INJEKSI LIVEWIRE-SAFE:
     * Service di-resolve langsung dari container di dalam method action.
     * Ini menghindari masalah serialisasi karena service TIDAK disimpan
     * sebagai properti Livewire — hanya di-resolve saat dibutuhkan.
     *
     * Flow:
     * 1. Guard client-side (minimal 1 baris diisi, tanggal ada)
     * 2. app(DailyTransactionService::class)->processBatchTransactions()
     *    → validateBatch()    : PRD Aturan #2, #3, negatif, masa depan
     *    → DB::transaction()  : atomik — rollback jika ada satu yang gagal
     *    → updateOrCreate()   : PRD Aturan #3 (unik per product+user+date)
     *    → remaining_qty      : dihitung Service, PRD Aturan #1
     * 3. Sukses → successMessage + resetForm() + pertahankan tanggal
     * 4. ValidationException → tampilkan pesan spesifik dari Service
     * 5. Throwable → generic error + logger (DB sudah di-rollback otomatis)
     */
    public function submit(): void
    {
        $this->successMessage = '';
        $this->errorMessage   = '';

        // ── Guard 1: Minimal 1 baris harus diisi ─────────────────────────────
        $filledCount = collect($this->rows)->filter(fn ($r) => $r['deposited_qty'] > 0)->count();

        if ($filledCount === 0) {
            $this->errorMessage = 'Minimal satu produk harus memiliki Jumlah Titip lebih dari 0.';
            return;
        }

        // ── Guard 2: Tanggal wajib ada ────────────────────────────────────────
        if (empty($this->date)) {
            $this->errorMessage = 'Tanggal transaksi wajib diisi.';
            return;
        }

        try {
            // ── Resolve Service fresh dari IoC container ──────────────────────
            // app() tidak perlu inject ke constructor — aman untuk Livewire
            /** @var DailyTransactionService $service */
            $service = app(DailyTransactionService::class);

            // ── Panggil Service: validasi + DB::transaction() + upsert ────────
            $saved = $service->processBatchTransactions(
                date:   $this->date,
                userId: auth()->id(),
                rows:   $this->rows,
            );

            // ── Sukses ────────────────────────────────────────────────────────
            $count            = $saved->count();
            $tanggalFormatted = now()->parse($this->date)->translatedFormat('d M Y');

            // Simpan tanggal sebelum reset, lalu pulihkan
            $savedDate = $this->date;
            $this->resetForm(); // Ini akan membersihkan form DAN menghapus successMessage lama
            $this->date = $savedDate;

            // TETAPKAN PESAN SUKSES DI SINI (Setelah resetForm)
            $this->successMessage = "✅ {$count} produk berhasil dicatat untuk tanggal {$tanggalFormatted}.";

        } catch (ValidationException $e) {
            // Pesan error spesifik dari validateBatch() di Service
            $messages           = collect($e->errors())->flatten();
            $this->errorMessage = $messages->first() ?? 'Validasi gagal. Periksa kembali data Anda.';

        } catch (\Throwable $e) {
            // DB::transaction() sudah rollback otomatis — tidak ada data korup
            $this->errorMessage = 'Terjadi kesalahan sistem saat menyimpan. Silakan coba lagi.';

            logger()->error('DailyTransactionForm::submit() error', [
                'user_id' => auth()->id(),
                'date'    => $this->date,
                'message' => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ]);
        }
    }

    // =========================================================================
    // RENDER
    // =========================================================================

    public function render()
    {
        return view('livewire.daily-transaction-form', [
            'totalDeposited'  => $this->getTotalDepositedProperty(),
            'totalSold'       => $this->getTotalSoldProperty(),
            'totalRemaining'  => $this->getTotalRemainingProperty(),
            'filledRowsCount' => $this->getFilledRowsCountProperty(),
        ]);
    }
}
