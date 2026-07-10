<x-app-layout>
<div class="min-h-screen bg-background-warm">

    {{-- ═══════════════════════════════════════════════════════════════
         HERO SECTION — Selamat Datang Banner
    ═══════════════════════════════════════════════════════════════ --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 border-b border-amber-100">

        {{-- ── Animated Particle Orbs (CSS-only, absolute positioned) ── --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
            {{-- Base blurred orbs (static depth layers) --}}
            <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-amber-400/15 blur-3xl"></div>
            <div class="absolute top-0 right-1/4 h-64 w-64 rounded-full bg-orange-300/15 blur-2xl"></div>
            <div class="absolute -bottom-8 -left-8 h-40 w-40 rotate-45 rounded-3xl bg-amber-500/5 border border-amber-300/20"></div>

            {{-- Speed up animations (cut duration in half for faster movement) --}}
            <style>
                @keyframes float-a { 0%,100%{transform:translateY(0) scale(1)} 50%{transform:translateY(-20px) scale(1.06)} }
                @keyframes float-b { 0%,100%{transform:translateY(0) scale(1)} 50%{transform:translateY(-15px) scale(0.95)} }
                @keyframes float-c { 0%,100%{transform:translateY(0) rotate(0deg)} 50%{transform:translateY(-25px) rotate(12deg)} }
                @keyframes pulse-glow { 0%,100%{opacity:0.25} 50%{opacity:0.5} }
                .orb-a { animation: float-a 2.5s ease-in-out infinite; }
                .orb-b { animation: float-b 3.5s ease-in-out infinite 0.5s; }
                .orb-c { animation: float-c 3s ease-in-out infinite 0.2s; }
                .orb-d { animation: float-a 4s ease-in-out infinite 1s; }
                .orb-glow { animation: pulse-glow 2s ease-in-out infinite; }
            </style>

            {{-- Enhanced Contrast & Tighter Blurs for high visibility --}}
            {{-- Particle orb 1: large amber --}}
            <div class="orb-a absolute top-4 left-[60%] h-20 w-20 rounded-full bg-amber-400/45 blur-lg"></div>
            {{-- Particle orb 2: small orange --}}
            <div class="orb-b absolute top-10 left-[15%] h-10 w-10 rounded-full bg-orange-400/40 blur-sm"></div>
            {{-- Particle orb 3: medium yellow --}}
            <div class="orb-c absolute bottom-4 right-[20%] h-14 w-14 rounded-full bg-yellow-400/45 blur-md"></div>
            {{-- Particle orb 4: tiny warm --}}
            <div class="orb-d absolute top-1/2 left-[40%] h-6 w-6 rounded-full bg-amber-500/50 border border-amber-400/30"></div>
            {{-- Glow accent --}}
            <div class="orb-glow absolute top-2 right-8 h-32 w-32 rounded-full bg-orange-300/45 blur-2xl"></div>

            {{-- Dot grid SVG --}}
            <svg class="absolute bottom-0 left-0 w-full opacity-[0.04]" viewBox="0 0 400 80" xmlns="http://www.w3.org/2000/svg">
                <pattern id="dots" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="2" fill="#92400e"/>
                </pattern>
                <rect width="400" height="80" fill="url(#dots)"/>
            </svg>
        </div>

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                <div>
                    <div class="flex items-center gap-2.5 mb-2">
                        <div class="h-9 w-9 rounded-xl bg-primary-container flex items-center justify-center shadow-sm shrink-0">
                            <span class="font-mono font-bold text-label-md text-on-primary leading-none">T</span>
                        </div>
                        <span class="font-mono text-label-sm text-amber-700/70 uppercase tracking-wider">Tenong.id</span>
                    </div>
                    <h1 class="font-sans font-extrabold text-2xl sm:text-3xl text-on-surface tracking-tight leading-tight">
                        Selamat datang, <span class="text-primary">{{ auth()->user()->name }}</span> 👋
                    </h1>
                    <p class="mt-1.5 font-sans text-body-sm text-on-surface-v max-w-lg">
                        Ini adalah pusat kendali harian Anda. Pantau penjualan, setoran, dan tagihan dari sini.
                    </p>
                    <div class="flex items-center gap-2 mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/60 border border-amber-200 shadow-sm">
                            <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
                            <span class="font-mono text-label-sm text-on-surface-v">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d M Y') }}</span>
                        </span>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="flex flex-col sm:flex-col gap-2.5 shrink-0">
                    <a href="{{ route('transactions.index') }}"
                       class="w-full sm:w-auto bg-gray-900 hover:bg-gray-800 text-white px-5 py-2.5 rounded-full font-sans font-semibold text-label-md transition-all shadow-sm flex items-center justify-center gap-2">
                        <span>📝</span> Form Transaksi
                    </a>
                    <a href="{{ route('settlements.index') }}"
                       class="w-full sm:w-auto bg-white hover:bg-surface-low text-on-surface border border-outline-v/30 px-5 py-2.5 rounded-full font-sans font-semibold text-label-md transition-all shadow-sm flex items-center justify-center gap-2">
                        <span>💰</span> Setoran Harian
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         MAIN DASHBOARD CONTENT
    ═══════════════════════════════════════════════════════════════ --}}
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8 sm:space-y-10">

        {{-- ── Quick Stats Grid ── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">

            @php
                $userId = auth()->id();
                $today = now()->toDateString();

                // Today's sold qty & earned
                $todayTx = \App\Models\DailyTransaction::with('product')
                    ->where('user_id', $userId)
                    ->whereDate('date', $today)
                    ->get();
                $totalLaku = $todayTx->sum('sold_qty');
                
                // Yesterday for trend
                $yesterday = now()->subDay()->toDateString();
                $yesterdayLaku = \App\Models\DailyTransaction::where('user_id', $userId)
                    ->whereDate('date', $yesterday)->sum('sold_qty');
                $soldTrend = $yesterdayLaku > 0 ? (($totalLaku - $yesterdayLaku) / $yesterdayLaku) * 100 : 0;

                // Total unpaid debt
                $allTx = \App\Models\DailyTransaction::with('product')->where('user_id', $userId)->get();
                $globalExpected = $allTx->sum(fn($t) => $t->sold_qty * ($t->product->price ?? 0));
                $globalActual   = \App\Models\DailySettlement::where('user_id', $userId)->sum('total_amount');
                $totalDebt      = max(0, $globalExpected - $globalActual);
                
                // Total Setoran Today
                $totalDisetor = \App\Models\DailySettlement::where('user_id', $userId)->whereDate('date', $today)->sum('total_amount');

                // Active products
                $activeProducts = \App\Models\Product::where('status', 'active')->count();
            @endphp

            {{-- Card 1: Penjualan Hari Ini --}}
            <div class="p-4 sm:p-6 bg-surface-card border border-outline-v/15 rounded-2xl shadow-[0_4px_6px_-1px_rgb(0_0_0/0.05)] hover:shadow-lg transition-shadow">
                <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider mb-2">Penjualan Hari Ini</p>
                <p class="font-sans font-bold text-2xl sm:text-3xl text-on-surface">{{ number_format($totalLaku) }} <span class="text-label-md font-medium text-on-surface-v">pcs</span></p>
                <div class="mt-3 flex items-center gap-1.5 font-mono text-[11px]">
                    @if($soldTrend >= 0)
                        <span class="text-green-600 bg-green-50 px-1.5 py-0.5 rounded flex items-center gap-0.5">↑ {{ number_format($soldTrend, 1) }}%</span>
                    @else
                        <span class="text-red-600 bg-red-50 px-1.5 py-0.5 rounded flex items-center gap-0.5">↓ {{ number_format(abs($soldTrend), 1) }}%</span>
                    @endif
                    <span class="text-on-surface-v">vs kemarin</span>
                </div>
            </div>

            {{-- Card 2: Uang Disetor --}}
            <div class="p-4 sm:p-6 bg-surface-card border border-outline-v/15 rounded-2xl shadow-[0_4px_6px_-1px_rgb(0_0_0/0.05)] hover:shadow-lg transition-shadow">
                <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider mb-2">Total Setoran Harian</p>
                <p class="font-sans font-bold text-2xl sm:text-3xl text-tertiary">Rp {{ number_format($totalDisetor, 0, ',', '.') }}</p>
                <p class="font-sans text-label-sm text-on-surface-v mt-2">Menunggu konfirmasi produsen</p>
            </div>

            {{-- Card 3: Sisa Tagihan --}}
            <div class="p-4 sm:p-6 bg-surface-card border border-piutang-accent/30 rounded-2xl shadow-[0_4px_6px_-1px_rgb(0_0_0/0.05)] bg-piutang-accent/5 hover:shadow-lg transition-shadow">
                <p class="font-mono text-label-sm text-piutang-accent uppercase tracking-wider mb-2">Sisa Tagihan (Hutang)</p>
                <p class="font-sans font-bold text-2xl sm:text-3xl text-piutang-accent">Rp {{ number_format($totalDebt, 0, ',', '.') }}</p>
                <a href="{{ route('sisa-tagihan') }}" class="font-sans text-label-sm text-piutang-accent mt-2 inline-block hover:underline underline-offset-2">Lihat Rincian →</a>
            </div>

            {{-- Card 4: Produk Aktif --}}
            <div class="p-4 sm:p-6 bg-surface-card border border-outline-v/15 rounded-2xl shadow-[0_4px_6px_-1px_rgb(0_0_0/0.05)] hover:shadow-lg transition-shadow">
                <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider mb-2">Produk Aktif</p>
                <p class="font-sans font-bold text-2xl sm:text-3xl text-on-surface">{{ $activeProducts }} <span class="text-label-md font-medium text-on-surface-v">item</span></p>
                <a href="{{ route('products.index') }}" class="font-sans text-label-sm text-primary mt-2 inline-block hover:underline underline-offset-2">Kelola Produk →</a>
            </div>
        </div>

    {{-- ═══════════════════════════════════════════════════════════════
         SETORAN TREND CHART
    ═══════════════════════════════════════════════════════════════ --}}
    @php
        $settlementFrom = now()->subDays(29)->startOfDay()->toDateString();
        $settlementTo   = now()->toDateString();
        $settlementDays = collect(range(29, 0))->map(fn($i) => now()->subDays($i)->toDateString());

        $settlements = \App\Models\DailySettlement::where('user_id', auth()->id())
            ->whereDate('date', '>=', $settlementFrom)
            ->whereDate('date', '<=', $settlementTo)
            ->orderBy('date')->get()
            ->keyBy(fn($s) => \Carbon\Carbon::parse($s->date)->toDateString());

        $settlementLabels  = $settlementDays->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))->values()->toArray();
        $settlementAmounts = $settlementDays->map(fn($d) => (int)($settlements->get($d)?->total_amount ?? 0))->values()->toArray();
        $settlementJson    = json_encode(['labels' => $settlementLabels, 'amounts' => $settlementAmounts]);
    @endphp

    <div x-data="{ settlementData: {{ $settlementJson }}, settlementChart: null }"
         x-init="
            $nextTick(() => {
                const ctx = document.getElementById('settlementTrendChart');
                if (!ctx) return;
                if (settlementChart) settlementChart.destroy();
                settlementChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: settlementData.labels,
                        datasets: [{
                            label: 'Uang Disetor (Rp)',
                            data: settlementData.amounts,
                            backgroundColor: '#10B981',
                            borderRadius: 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#1f1b17',
                                titleFont: { family: 'Hanken Grotesk', size: 13, weight: '600' },
                                bodyFont: { family: 'JetBrains Mono', size: 12 },
                                padding: 12,
                                cornerRadius: 10,
                                callbacks: { label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID') }
                            }
                        },
                        scales: {
                            x: { grid: { display: false }, ticks: { font: { family: 'JetBrains Mono', size: 11 }, maxTicksLimit: 10 } },
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(134, 116, 97, 0.08)', drawBorder: false },
                                ticks: {
                                    font: { family: 'JetBrains Mono', size: 11 }, color: '#534434',
                                    callback: val => val >= 1000 ? 'Rp ' + (val/1000) + 'K' : 'Rp ' + val
                                }
                            }
                        }
                    }
                });
            });
         ">
        <div class="bg-surface-card rounded-2xl border border-outline-v/20 shadow-[0_4px_6px_-1px_rgb(0_0_0/0.05)] overflow-hidden">
            <div class="px-5 py-4 border-b border-outline-v/15 flex items-center justify-between">
                <div>
                    <h2 class="font-sans font-semibold text-body-md text-on-surface">Tren Setoran Harian</h2>
                    <p class="font-sans text-label-sm text-on-surface-v mt-0.5">Total uang yang Anda setor ke Produsen per hari (30 hari terakhir)</p>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <span class="h-3 w-3 rounded-sm bg-tertiary/70"></span>
                    <span class="font-mono text-label-sm text-on-surface-v">Setoran (Rp)</span>
                </div>
            </div>
            <div class="p-4 sm:p-5">
                <div class="relative h-64 sm:h-80 w-full">
                    <canvas id="settlementTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endpush

</x-app-layout>
