{{--
    PRODUCER ANALYTICS DASHBOARD (Task 3.1)
    Chart.js di-inisialisasi via Alpine x-init agar aman di ekosistem Livewire.
    CDN Chart.js di-load lewat @push('scripts') ke layout.
--}}

{{-- PENTING: Inject data PHP ke dalam tag <script> yang aman --}}
@php
    $trendData = json_decode($trendJson, true);
@endphp

<div class="min-h-screen bg-background-warm"
     x-data="{
        trendChart: null,
        barChart: null,
        trendData: {{ $trendJson }},
     }"
     x-init="
        // Inisialisasi Chart.js setelah Alpine mounted — aman dari Livewire re-render
        $nextTick(() => {
            // ── Grafik Garis: Tren Harian Laku vs Titip ─────────────
            const lineCtx = document.getElementById('trendLineChart');
            if (lineCtx) {
                if (trendChart) trendChart.destroy();
                trendChart = new Chart(lineCtx, {
                    type: 'line',
                    data: {
                        labels: trendData.labels,
                        datasets: [
                            {
                                label: 'Laku (pcs)',
                                data: trendData.soldData,
                                borderColor: '#10B981',
                                backgroundColor: 'rgba(16, 185, 129, 0.08)',
                                borderWidth: 2.5,
                                pointRadius: 3,
                                pointHoverRadius: 6,
                                pointBackgroundColor: '#10B981',
                                fill: true,
                                tension: 0.4,
                            },
                            {
                                label: 'Titip (pcs)',
                                data: trendData.titipData,
                                borderColor: '#F59E0B',
                                backgroundColor: 'rgba(245, 158, 11, 0.06)',
                                borderWidth: 2,
                                pointRadius: 2,
                                pointHoverRadius: 5,
                                pointBackgroundColor: '#F59E0B',
                                borderDash: [5, 3],
                                fill: true,
                                tension: 0.4,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: {
                                labels: {
                                    font: { family: 'JetBrains Mono', size: 12 },
                                    color: '#534434',
                                    usePointStyle: true,
                                    pointStyleWidth: 10,
                                }
                            },
                            tooltip: {
                                backgroundColor: '#1f1b17',
                                titleFont: { family: 'Hanken Grotesk', size: 13, weight: '600' },
                                bodyFont:  { family: 'JetBrains Mono', size: 12 },
                                padding: 12,
                                cornerRadius: 10,
                            }
                        },
                        scales: {
                            x: {
                                grid: { color: 'rgba(134, 116, 97, 0.08)', drawBorder: false },
                                ticks: { font: { family: 'JetBrains Mono', size: 11 }, color: '#534434' }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(134, 116, 97, 0.08)', drawBorder: false },
                                ticks: { font: { family: 'JetBrains Mono', size: 11 }, color: '#534434', precision: 0 }
                            }
                        }
                    }
                });
            }

            // ── Grafik Batang: Komparasi Tagihan 30 Hari ────────────
            const barCtx = document.getElementById('tagihanBarChart');
            if (barCtx) {
                if (barChart) barChart.destroy();
                barChart = new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: trendData.labels,
                        datasets: [
                            {
                                label: 'Tagihan Harian (Rp)',
                                data: trendData.tagihan,
                                backgroundColor: 'rgba(245, 158, 11, 0.75)',
                                borderColor: '#F59E0B',
                                borderWidth: 1.5,
                                borderRadius: 6,
                                borderSkipped: false,
                                hoverBackgroundColor: 'rgba(133, 83, 0, 0.85)',
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                labels: {
                                    font: { family: 'JetBrains Mono', size: 12 },
                                    color: '#534434',
                                    usePointStyle: true,
                                }
                            },
                            tooltip: {
                                backgroundColor: '#1f1b17',
                                titleFont: { family: 'Hanken Grotesk', size: 13, weight: '600' },
                                bodyFont:  { family: 'JetBrains Mono', size: 12 },
                                padding: 12,
                                cornerRadius: 10,
                                callbacks: {
                                    label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID'),
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { font: { family: 'JetBrains Mono', size: 11 }, color: '#534434', maxTicksLimit: 10 }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(134, 116, 97, 0.08)', drawBorder: false },
                                ticks: {
                                    font: { family: 'JetBrains Mono', size: 11 },
                                    color: '#534434',
                                    callback: val => 'Rp ' + (val >= 1000 ? (val/1000) + 'K' : val)
                                }
                            }
                        }
                    }
                });
            }
        });
     ">

    {{-- ── Page Header ────────────────────────────────────────────── --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-stone-900 via-amber-950 to-stone-900 border-b border-amber-900/40">
        {{-- Decorative --}}
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute -top-20 -right-20 h-72 w-72 rounded-full bg-amber-500/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-40 w-40 rounded-full bg-orange-400/10 blur-2xl"></div>
        </div>
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/20 border border-amber-500/30 mb-3">
                        <svg class="h-3.5 w-3.5 text-amber-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M15.5 2A1.5 1.5 0 0 0 14 3.5v13a1.5 1.5 0 0 0 3 0v-13A1.5 1.5 0 0 0 15.5 2ZM9.5 6A1.5 1.5 0 0 0 8 7.5v9a1.5 1.5 0 0 0 3 0v-9A1.5 1.5 0 0 0 9.5 6ZM3.5 10A1.5 1.5 0 0 0 2 11.5v5a1.5 1.5 0 0 0 3 0v-5A1.5 1.5 0 0 0 3.5 10Z" />
                        </svg>
                        <span class="font-mono text-label-sm text-amber-300 uppercase tracking-wider">Analytics</span>
                    </span>
                    <h1 class="font-sans font-extrabold text-2xl sm:text-3xl text-white tracking-tight">
                        Analisis Produsen
                    </h1>
                    <p class="mt-1.5 font-sans text-body-sm text-amber-200/60 max-w-lg">
                        Tren penjualan & komparasi titipan vs laku selama 30 hari terakhir.
                    </p>
                </div>
                <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/5 border border-white/10">
                    <svg class="h-4 w-4 text-amber-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z" clip-rule="evenodd" />
                    </svg>
                    <span class="font-mono text-label-sm text-amber-200/70">30 Hari Terakhir</span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">

        {{-- ── Summary Stats ─────────────────────────────────────── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            @php
                $stats = [
                    ['label' => 'Total Laku (30H)', 'value' => number_format($totalSold) . ' pcs', 'icon' => '📦', 'color' => 'emerald'],
                    ['label' => 'Total Titip (30H)', 'value' => number_format($totalTitip) . ' pcs', 'icon' => '🚚', 'color' => 'amber'],
                    ['label' => 'Total Tagihan (30H)', 'value' => 'Rp ' . number_format($totalTagihan, 0, ',', '.'), 'icon' => '💵', 'color' => 'indigo'],
                    ['label' => 'Avg. Sell-Through', 'value' => $avgSellThrough . '%', 'icon' => '📊', 'color' => $avgSellThrough >= 70 ? 'emerald' : ($avgSellThrough >= 40 ? 'amber' : 'red')],
                ];
            @endphp
            @foreach($stats as $s)
                <div class="bg-surface-card rounded-2xl border border-outline-v/20 shadow-[0_4px_6px_-1px_rgb(0_0_0/0.05)] p-4 sm:p-5">
                    <div class="text-2xl mb-2">{{ $s['icon'] }}</div>
                    <p class="font-mono font-bold text-xl sm:text-2xl text-on-surface tracking-tight leading-none">{{ $s['value'] }}</p>
                    <p class="font-sans text-label-sm text-on-surface-v mt-1.5">{{ $s['label'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- ── Line Chart: Tren Penjualan Harian ──────────────────── --}}
        <div class="bg-surface-card rounded-2xl border border-outline-v/20 shadow-[0_4px_6px_-1px_rgb(0_0_0/0.05)] overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-outline-v/15 flex items-center justify-between">
                <div>
                    <h2 class="font-sans font-semibold text-body-md text-on-surface">Tren Penjualan Harian</h2>
                    <p class="font-sans text-label-sm text-on-surface-v mt-0.5">Perbandingan barang Laku vs Titip (pcs) per hari</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <div class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-tertiary"></span>
                        <span class="font-mono text-label-sm text-on-surface-v">Laku</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="h-2.5 w-7 border-b-2 border-dashed border-primary-container"></span>
                        <span class="font-mono text-label-sm text-on-surface-v">Titip</span>
                    </div>
                </div>
            </div>
            <div class="p-5 sm:p-6">
                <div class="relative h-64 sm:h-80 w-full">
                    <canvas id="trendLineChart"></canvas>
                </div>
            </div>
        </div>

        {{-- ── Bar Chart: Komparasi Tagihan ─────────────────────── --}}
        <div class="bg-surface-card rounded-2xl border border-outline-v/20 shadow-[0_4px_6px_-1px_rgb(0_0_0/0.05)] overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-outline-v/15">
                <h2 class="font-sans font-semibold text-body-md text-on-surface">Komparasi Tagihan Harian</h2>
                <p class="font-sans text-label-sm text-on-surface-v mt-0.5">Nilai tagihan (Rp) berdasarkan jumlah barang terjual per hari</p>
            </div>
            <div class="p-5 sm:p-6">
                <div class="relative h-64 sm:h-80 w-full">
                    <canvas id="tagihanBarChart"></canvas>
                </div>
            </div>
        </div>

        {{-- ── Product Performance Table ──────────────────────────── --}}
        <div class="bg-surface-card rounded-2xl border border-outline-v/20 shadow-[0_4px_6px_-1px_rgb(0_0_0/0.05)] overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-outline-v/15">
                <h2 class="font-sans font-semibold text-body-md text-on-surface">Performa Produk (Kumulatif)</h2>
                <p class="font-sans text-label-sm text-on-surface-v mt-0.5">Sell-through ratio per produk aktif</p>
            </div>
            <div class="w-full overflow-x-auto whitespace-nowrap">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-surface-low/60">
                            <th class="px-5 py-3 font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Produk</th>
                            <th class="px-4 py-3 font-mono text-label-sm text-on-surface-v uppercase tracking-wider text-center">Laku</th>
                            <th class="px-4 py-3 font-mono text-label-sm text-on-surface-v uppercase tracking-wider text-center">Titip</th>
                            <th class="px-4 py-3 font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Sell-Through</th>
                            <th class="px-4 py-3 font-mono text-label-sm text-on-surface-v uppercase tracking-wider text-center">Status</th>
                            <th class="px-4 py-3 font-mono text-label-sm text-on-surface-v uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-v/10">
                        @forelse($productStats as $p)
                            <tr class="hover:bg-amber-50/20 transition-colors">
                                <td class="px-5 py-3.5">
                                    <p class="font-sans text-body-sm text-on-surface font-medium">{{ $p['name'] }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="font-mono text-label-md text-tertiary font-semibold">{{ number_format($p['sold']) }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="font-mono text-label-md text-on-surface-v">{{ number_format($p['titip']) }}</span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex-1 h-2 rounded-full bg-surface-high overflow-hidden max-w-[80px]">
                                            <div class="h-full rounded-full transition-all
                                                @if($p['status'] === 'success') bg-tertiary
                                                @elseif($p['status'] === 'warning') bg-primary-container
                                                @else bg-error @endif"
                                                 style="width: {{ min(100, $p['sell_through']) }}%">
                                            </div>
                                        </div>
                                        <span class="font-mono text-label-sm text-on-surface-v whitespace-nowrap">{{ $p['sell_through'] }}%</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @if($p['status'] === 'success')
                                        <span class="badge badge-success">✓ Bagus</span>
                                    @elseif($p['status'] === 'warning')
                                        <span class="badge badge-warning">⚡ Perhatian</span>
                                    @else
                                        <span class="badge badge-error">⚠ Kritis</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <a href="{{ route('reports.pdf', ['start_date' => now()->subDays(29)->toDateString(), 'end_date' => now()->toDateString(), 'product_id' => $p['id']]) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-high border border-outline-v/20 hover:bg-red-50 hover:text-red-600 hover:border-red-200 text-on-surface font-sans text-label-sm transition-colors" title="Cetak Laporan 30 Hari">
                                        📄 Cetak PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center font-sans text-body-sm text-on-surface-v">
                                    Belum ada data transaksi yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ── Load Chart.js CDN (sekali, di bagian bawah) ──────────── --}}
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    @endpush

</div>
