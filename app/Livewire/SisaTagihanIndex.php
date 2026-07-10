<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\DailyTransaction;
use App\Models\DailySettlement;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class SisaTagihanIndex extends Component
{
    public $paymentAmounts = [];
    public $successMessage = '';
    public $errorMessage = '';

    public function bayarSetoran($productId)
    {
        $this->successMessage = '';
        $this->errorMessage = '';

        $nominalStr = $this->paymentAmounts[$productId] ?? '';
        $nominal = (int) preg_replace('/[^0-9]/', '', $nominalStr);

        if ($nominal <= 0) {
            $this->errorMessage = 'Nominal pembayaran harus lebih dari 0.';
            return;
        }

        try {
            DB::transaction(function () use ($productId, $nominal) {
                $userId = auth()->id();
                $product = Product::findOrFail($productId);
                $price = $product->price;

                // 1. Ambil semua record daily_transactions untuk produk ini
                // Diurutkan dari yang paling lama (FIFO)
                $transactions = DailyTransaction::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->orderBy('date', 'asc')
                    ->get();

                $modifiedDates = [];

                // 2. Loop dan distribusikan $nominal
                foreach ($transactions as $tx) {
                    if ($nominal <= 0) break;

                    $expected = $tx->sold_qty * $price;
                    $shortage = $expected - $tx->actual_amount;

                    if ($shortage > 0) {
                        $pay = min($shortage, $nominal);
                        $tx->actual_amount += $pay;
                        $tx->save();

                        $nominal -= $pay;
                        $modifiedDates[] = \Carbon\Carbon::parse($tx->date)->toDateString();
                    }
                }

                // Jika masih ada sisa $nominal (user bayar berlebih), catat di hari ini
                if ($nominal > 0) {
                    $today = now()->startOfDay();
                    $normalizedDate = $today->toDateTimeString();
                    $txToday = DailyTransaction::firstOrNew([
                        'user_id' => $userId,
                        'product_id' => $productId,
                        'date' => $normalizedDate,
                    ], [
                        'deposited_qty' => 0,
                        'sold_qty' => 0,
                        'remaining_qty' => 0,
                        'actual_amount' => 0,
                    ]);
                    $txToday->actual_amount += $nominal;
                    $txToday->save();
                    $modifiedDates[] = $today->toDateString();
                }

                $modifiedDates = array_unique($modifiedDates);

                // 3. Update total_amount pada DailySettlement untuk tanggal yang dimodifikasi
                foreach ($modifiedDates as $dateStr) {
                    $totalActualThatDay = DailyTransaction::where('user_id', $userId)
                        ->whereDate('date', $dateStr)
                        ->sum('actual_amount');

                    // Cari tanggal lengkap dari DB untuk updateOrCreate
                    $dateObj = \Carbon\Carbon::parse($dateStr)->startOfDay()->toDateTimeString();

                    DailySettlement::updateOrCreate(
                        ['user_id' => $userId, 'date' => $dateObj],
                        ['total_amount' => $totalActualThatDay]
                    );
                }

                // 4. Kalkulasi ulang receivable_balance untuk SEMUA hari secara kumulatif
                $allSettlements = DailySettlement::where('user_id', $userId)
                    ->orderBy('date', 'asc')
                    ->get();
                
                $cumulativeReceivable = 0;
                foreach ($allSettlements as $settlement) {
                    $expectedThatDay = DailyTransaction::with('product')
                        ->where('user_id', $userId)
                        ->whereDate('date', $settlement->date)
                        ->get()
                        ->sum(function($t) { return $t->sold_qty * ($t->product->price ?? 0); });
                    
                    $payableToday = max(0, $expectedThatDay - $settlement->total_amount);
                    $cumulativeReceivable += $payableToday;
                    
                    $settlement->receivable_balance = $cumulativeReceivable;
                    $settlement->save();
                }
            });

            $this->paymentAmounts[$productId] = '';
            $this->successMessage = 'Pembayaran hutang sebesar Rp ' . number_format($nominal, 0, ',', '.') . ' berhasil dicatat untuk hari ini.';
        } catch (\Throwable $th) {
            $this->errorMessage = 'Detail Error: ' . $th->getMessage();
        }
    }

    public function render()
    {
        $userId = auth()->id();

        // Ambil data rekap produk
        $products = Product::whereHas('dailyTransactions', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with(['dailyTransactions' => function($q) use ($userId) {
            $q->where('user_id', $userId);
        }])->get()->map(function ($product) {
            $totalSold = $product->dailyTransactions->sum('sold_qty');
            $expected = $totalSold * $product->price;
            $actual = $product->dailyTransactions->sum('actual_amount');
            $debt = max(0, $expected - $actual);

            return (object) [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'total_sold' => $totalSold,
                'expected' => $expected,
                'actual' => $actual,
                'debt' => $debt
            ];
        })->filter(function($p) {
            return $p->debt > 0; // Hanya tampilkan yang masih berhutang
        })->sortBy([
            ['debt', 'desc'],
            ['name', 'asc'],
        ])->values();

        $totalGlobalDebt = $products->sum('debt');

        return view('livewire.sisa-tagihan-index', [
            'products' => $products,
            'totalGlobalDebt' => $totalGlobalDebt
        ]);
    }
}
