{{--
    DailySettlementForm — Task 2.3 Revisi: Daily Settlement Per Produk (US-02)
    Aturan Bisnis:
    - expected_amount per produk = sold_qty × harga_produk
    - debt per produk = expected_amount - actual_amount (input user)
    - piutang bersifat kumulatif dan immutable setelah disimpan
    DESIGN.md: font-mono JetBrains Mono untuk semua nominal, rounded-xl cards
--}}
<div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">

    {{-- ── Page Header ──────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="font-sans font-bold text-headline-md text-on-surface">
                Setoran Harian
            </h1>
            <p class="font-sans text-body-sm text-on-surface-v mt-0.5">
                Input uang disetor per produk & rekonsiliasi Buku Besar Piutang.
            </p>
        </div>
        <div class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-card border border-outline-v/30 shrink-0">
            <svg class="h-4 w-4 text-on-surface-v" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <input type="date" wire:model.live="date" class="bg-transparent border-0 p-0 font-mono text-label-md text-on-surface focus:ring-0 cursor-pointer">
        </div>
    </div>

    {{-- ── Flash Messages ───────────────────────────────────────────── --}}
    @if($successMessage)
        <div class="rounded-xl bg-tertiary/10 border border-tertiary/30 px-4 py-3 flex items-start gap-3">
            <span class="text-tertiary text-lg leading-5 shrink-0">✅</span>
            <p class="font-sans text-body-sm text-tertiary font-medium">{{ $successMessage }}</p>
        </div>
    @endif
    @if($errorMessage)
        <div class="rounded-xl bg-error/10 border border-error/30 px-4 py-3 flex items-start gap-3">
            <span class="text-error text-lg leading-5 shrink-0">⚠️</span>
            <p class="font-sans text-body-sm text-error font-medium">{{ $errorMessage }}</p>
        </div>
    @endif

    {{-- Banner Removed --}}

    {{-- ── Piutang Terbawa dari Hari Sebelumnya ────────────────────── --}}
    @if($previousReceivable > 0)
        <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-piutang-accent/5 border border-piutang-accent/20">
            <svg class="h-5 w-5 text-piutang-accent shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
            </svg>
            <div>
                <p class="font-sans text-body-sm text-piutang-accent font-semibold">Piutang terbawa dari hari sebelumnya</p>
                <p class="font-mono text-label-md font-bold text-piutang-accent">
                    Rp {{ number_format($previousReceivable, 0, ',', '.') }}
                </p>
            </div>
        </div>
    @endif

    {{-- ── Tabel Input Setoran Per Produk ──────────────────────────── --}}
    <div class="card overflow-hidden">
        {{-- Card Header --}}
        <div class="px-5 py-4 bg-surface-low border-b border-outline-v/20 flex items-center justify-between">
            <h2 class="font-sans font-semibold text-body-md text-on-surface">
                Input Setoran Per Produk
            </h2>
            @if(!empty($rows))
                <span class="badge badge-success">{{ count($rows) }} produk laku</span>
            @else
                <span class="badge badge-critical">Belum ada transaksi</span>
            @endif
        </div>

        @if(!empty($rows))
            {{-- ── Desktop Header ────────────────────────────────────── --}}
            <div class="hidden md:grid md:grid-cols-12 gap-2 px-5 py-2.5 bg-surface-low/50 border-b border-outline-v/10">
                <div class="col-span-3">
                    <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Produk</p>
                </div>
                <div class="col-span-1 text-center">
                    <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Titip</p>
                </div>
                <div class="col-span-1 text-center">
                    <p class="font-mono text-label-sm text-tertiary uppercase tracking-wider">Laku</p>
                </div>
                <div class="col-span-2 text-right">
                    <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Harga/pcs</p>
                </div>
                <div class="col-span-2 text-right">
                    <p class="font-mono text-label-sm text-primary uppercase tracking-wider">Tagihan</p>
                </div>
                <div class="col-span-2 text-center">
                    <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Disetor (Rp)</p>
                </div>
                <div class="col-span-1 text-right">
                    <p class="font-mono text-label-sm text-piutang-accent uppercase tracking-wider">Piutang</p>
                </div>
            </div>

            {{-- ── Product Rows ───────────────────────────────────────── --}}
            <div class="divide-y divide-outline-v/10">
                @foreach($rows as $txId => $row)
                    <div class="flex flex-col md:grid md:grid-cols-12 gap-3 md:gap-2 px-5 py-4
                                {{ $row['debt'] > 0 ? 'bg-piutang-accent/3' : 'bg-tertiary/3' }}"
                         wire:key="settlement-row-{{ $txId }}">

                        {{-- Nama Produk --}}
                        <div class="md:col-span-3 flex items-center gap-2.5">
                            <div class="h-9 w-9 rounded-lg bg-surface-low flex items-center justify-center shrink-0">
                                <span class="font-mono text-label-sm text-on-surface-v font-bold">
                                    {{ strtoupper(substr($row['product_name'], 0, 2)) }}
                                </span>
                            </div>
                            <p class="font-sans text-body-sm text-on-surface font-medium truncate">
                                {{ $row['product_name'] }}
                            </p>
                        </div>

                        {{-- Mobile labels + Data Grid --}}
                        <div class="grid grid-cols-2 md:contents gap-x-4 gap-y-2">

                            {{-- Titip (pcs) --}}
                            <div class="md:col-span-1 flex flex-col items-start md:items-center justify-center">
                                <p class="font-mono text-label-sm text-on-surface-v md:hidden">Titip</p>
                                <span class="font-mono text-label-md text-on-surface-v font-semibold">{{ $row['deposited_qty'] }} pcs</span>
                            </div>

                            {{-- Laku (pcs) --}}
                            <div class="md:col-span-1 flex flex-col items-start md:items-center justify-center">
                                <p class="font-mono text-label-sm text-tertiary md:hidden">Laku</p>
                                <span class="font-mono text-label-md text-tertiary font-semibold">{{ $row['sold_qty'] }} pcs</span>
                            </div>

                            {{-- Harga/pcs --}}
                            <div class="md:col-span-2 flex flex-col items-start md:items-end justify-center">
                                <p class="font-mono text-label-sm text-on-surface-v md:hidden">Harga/pcs</p>
                                <span class="font-mono text-label-md text-on-surface-v">
                                    @if($row['price'] > 0)
                                        Rp {{ number_format($row['price'], 0, ',', '.') }}
                                    @else
                                        <span class="text-outline italic">Belum ada harga</span>
                                    @endif
                                </span>
                            </div>

                            {{-- Total Tagihan --}}
                            <div class="md:col-span-2 flex flex-col items-start md:items-end justify-center">
                                <p class="font-mono text-label-sm text-primary md:hidden">Tagihan</p>
                                <span class="font-mono text-label-md text-primary font-semibold">
                                    Rp {{ number_format($row['expected_amount'], 0, ',', '.') }}
                                </span>
                            </div>

                            {{-- Input: Uang Disetor --}}
                            <div class="col-span-2 md:col-span-2 flex flex-col items-start md:items-center justify-center">
                                <p class="font-mono text-label-sm text-on-surface-v md:hidden mb-1">Disetor (Rp)</p>
                                <input
                                    type="number"
                                    wire:model.live.debounce.300ms="rows.{{ $txId }}.actual_amount"
                                    wire:key="input-actual-{{ $txId }}"
                                    id="actual-{{ $txId }}"
                                    min="0"
                                    max="{{ $row['expected_amount'] }}"
                                    placeholder="0"
                                    class="w-full md:w-28 text-center input-field py-1.5 font-mono text-label-md
                                           appearance-none [&::-webkit-inner-spin-button]:appearance-none
                                           [&::-webkit-outer-spin-button]:appearance-none
                                           focus:ring-primary-container/40 focus:border-primary-container"
                                >
                            </div>

                            {{-- Piutang per produk --}}
                            <div class="md:col-span-1 flex flex-col items-start md:items-end justify-center">
                                <p class="font-mono text-label-sm text-piutang-accent md:hidden">Piutang</p>
                                <span class="font-mono text-label-md font-semibold
                                             {{ $row['debt'] > 0 ? 'text-piutang-accent' : 'text-tertiary' }}">
                                    @if($row['debt'] > 0)
                                        Rp {{ number_format($row['debt'], 0, ',', '.') }}
                                    @else
                                        <span class="text-tertiary">✓ Lunas</span>
                                    @endif
                                </span>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ── Summary Bar ────────────────────────────────────────── --}}
            <div class="border-t border-outline-v/20 bg-surface-low divide-y divide-outline-v/10">

                {{-- Total Tagihan --}}
                <div class="flex items-center justify-between px-5 py-3">
                    <span class="font-sans text-body-sm text-on-surface-v">Tagihan Hari Ini</span>
                    <span class="font-mono text-label-md font-bold text-primary">
                        Rp {{ number_format($totalExpected, 0, ',', '.') }}
                    </span>
                </div>

                {{-- Total Disetor --}}
                <div class="flex items-center justify-between px-5 py-3">
                    <span class="font-sans text-body-sm text-on-surface-v">Uang Disetor</span>
                    <span class="font-mono text-label-md font-bold text-tertiary">
                        Rp {{ number_format($totalActual, 0, ',', '.') }}
                    </span>
                </div>

                {{-- Piutang Hari Ini --}}
                <div class="flex items-center justify-between px-5 py-3 bg-piutang-accent/5">
                    <div>
                        <span class="font-sans text-body-sm font-semibold text-piutang-accent">Tunggakan Hari Ini</span>
                        <p class="font-mono text-label-sm text-on-surface-v">Tagihan Hari Ini − Uang Disetor</p>
                    </div>
                    <span class="font-mono text-label-md font-bold text-piutang-accent">
                        Rp {{ number_format($totalDebtToday, 0, ',', '.') }}
                    </span>
                </div>

                {{-- Piutang Kumulatif --}}
                @if($previousReceivable > 0 || $cumulativeDebt > 0)
                    <div class="flex items-center justify-between px-5 py-3.5 bg-piutang-accent/10">
                        <div>
                            <span class="font-sans text-body-sm font-bold text-piutang-accent">Total Tunggakan Keseluruhan</span>
                            <p class="font-mono text-label-sm text-on-surface-v">Tunggakan hari ini + terbawa</p>
                        </div>
                        <span class="font-mono text-stat-value font-bold text-piutang-accent">
                            Rp {{ number_format($cumulativeDebt, 0, ',', '.') }}
                        </span>
                    </div>
                @endif
            </div>

        @else
            {{-- Empty State --}}
            <div class="px-5 py-12 text-center">
                <svg class="h-14 w-14 text-outline mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                </svg>
                <p class="font-sans font-semibold text-body-md text-on-surface">Belum ada transaksi laku hari ini</p>
                <p class="font-sans text-body-sm text-on-surface-v mt-1">
                    Isi <a href="{{ route('transactions.index') }}" class="text-primary-container hover:underline font-medium">form transaksi</a> terlebih dahulu.
                </p>
            </div>
        @endif
    </div>

    {{-- ── Tombol Submit ────────────────────────────────────────────── --}}
    @if($hasTransactions)
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="font-mono text-label-sm text-on-surface-v text-center sm:text-left">
                Isi kolom "Disetor" untuk setiap produk, lalu klik Simpan.
            </p>
            <button
                type="button"
                wire:click="submit"
                wire:loading.attr="disabled"
                id="btn-submit-settlement"
                class="{{ $isEditMode ? 'bg-blue-600 hover:bg-blue-700' : 'bg-amber-500 hover:bg-amber-600' }} text-white px-6 py-2.5 rounded-full font-semibold flex items-center justify-center gap-2 transition-all shadow-sm min-w-[140px] w-full sm:w-auto">

                <span wire:loading.remove wire:target="submit" class="flex items-center gap-2">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                    </svg>
                    {{ $isEditMode ? 'Perbarui Setoran' : 'Simpan Setoran' }}
                </span>
                <span wire:loading wire:target="submit" class="flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Menyimpan...
                </span>
            </button>
        </div>
    @endif

</div>

@push('scripts')
<script>
    document.addEventListener('keydown', function(e) {
        // Shortcut: Ctrl+S or Cmd+S to Save
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            const btn = document.getElementById('btn-submit-settlement');
            if (btn && !btn.disabled) {
                btn.click();
            }
            return;
        }
        
        // Arrow Keys Navigation for Inputs (Up/Down)
        if (e.target.tagName === 'INPUT' && e.target.type === 'number' && e.target.id.startsWith('actual-')) {
            let inputs = Array.from(document.querySelectorAll('input[id^="actual-"]'));
            let index = inputs.indexOf(e.target);
            
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (index < inputs.length - 1) { 
                    inputs[index + 1].focus(); 
                    inputs[index + 1].select(); 
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (index > 0) { 
                    inputs[index - 1].focus(); 
                    inputs[index - 1].select(); 
                }
            }
        }
    });
</script>
@endpush
