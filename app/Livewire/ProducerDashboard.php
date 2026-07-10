<?php

namespace App\Livewire;

use App\Models\DailyTransaction;
use App\Models\Product;
use Illuminate\Support\Carbon;
use Livewire\Component;

class ProducerDashboard extends Component
{
    /**
     * Ambil data tren penjualan 30 hari terakhir.
     * Mengembalikan array JSON-ready untuk Chart.js.
     */
    private function getTrendData(): array
    {
        // Hari ini diikutsertakan — range: 29 hari lalu s.d. hari ini (inklusif)
        $from = now()->subDays(29)->startOfDay()->toDateString();
        $to   = now()->toDateString();

        $days = collect(range(29, 0))->map(fn($i) => now()->subDays($i)->toDateString());

        $transactions = DailyTransaction::with('product')
            ->whereDate('date', '>=', $from)
            ->whereDate('date', '<=', $to)
            ->get()
            ->groupBy(fn($t) => Carbon::parse($t->date)->toDateString());

        $labels = [];
        $soldData = [];
        $titipData = [];
        $tagihan = [];

        foreach ($days as $day) {
            $labels[] = Carbon::parse($day)->format('d/m');
            $txsOnDay = $transactions->get($day, collect());
            $soldData[]  = $txsOnDay->sum('sold_qty');
            $titipData[] = $txsOnDay->sum('deposited_qty');
            $tagihan[]   = $txsOnDay->sum(fn($t) => $t->sold_qty * ($t->product->price ?? 0));
        }

        return compact('labels', 'soldData', 'titipData', 'tagihan');
    }

    /**
     * Ambil ringkasan performa per produk.
     */
    private function getProductStats(): \Illuminate\Support\Collection
    {
        return Product::withSum(['dailyTransactions as total_sold'], 'sold_qty')
            ->withSum(['dailyTransactions as total_titip'], 'deposited_qty')
            ->where('status', 'active')
            ->orderByDesc('total_sold')
            ->take(8)
            ->get()
            ->map(function ($p) {
                $sellThrough = $p->total_titip > 0
                    ? round(($p->total_sold / $p->total_titip) * 100, 1)
                    : 0;
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'sold' => $p->total_sold ?? 0,
                    'titip' => $p->total_titip ?? 0,
                    'sell_through' => $sellThrough,
                    'status' => $sellThrough >= 70 ? 'success' : ($sellThrough >= 40 ? 'warning' : 'critical'),
                ];
            });
    }

    public function render()
    {
        $trend = $this->getTrendData();
        $productStats = $this->getProductStats();

        // Hitung totals langsung dari trend yang sudah inklusif hari ini
        $totalSold30Days  = (int) array_sum($trend['soldData']);
        $totalTitip30Days = (int) array_sum($trend['titipData']);
        $totalTagihan     = (float) array_sum($trend['tagihan']);
        $avgSellThrough   = $totalTitip30Days > 0
            ? round(($totalSold30Days / $totalTitip30Days) * 100, 1)
            : 0;

        return view('livewire.producer-dashboard', [
            'trendJson'      => json_encode($trend),
            'productStats'   => $productStats,
            'totalSold'      => $totalSold30Days,
            'totalTitip'     => $totalTitip30Days,
            'totalTagihan'   => $totalTagihan,
            'avgSellThrough' => $avgSellThrough,
        ]);
    }
}
