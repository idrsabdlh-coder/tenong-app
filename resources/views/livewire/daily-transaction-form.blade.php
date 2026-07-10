{{--
    Livewire View: DailyTransactionForm
    Task 2.1 — Batch Transaction Form (PRD US-01)

    DESIGN.md tokens:
    - bg-background-warm    → halaman canvas (Level 0)
    - card / bg-surface-card → baris produk (Level 1)
    - btn-primary            → tombol Simpan (rounded-full, amber)
    - font-mono / text-label-md → semua angka (JetBrains Mono)
    - field-readonly         → kolom Sisa Barang (abu-abu, pointer-events-none)
--}}
<div class="space-y-5">

    {{-- ── Flash Messages ──────────────────────────────────────── --}}
    @if($successMessage)
        <div class="flash-success" role="alert" x-data x-init="setTimeout(() => $el.remove(), 5000)">
            <svg class="h-5 w-5 text-tertiary shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
            </svg>
            <span class="font-sans text-body-sm">{{ $successMessage }}</span>
        </div>
    @endif

    @if($errorMessage)
        <div class="flash-error" role="alert">
            <svg class="h-5 w-5 text-error shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
            </svg>
            <span class="font-sans text-body-sm">{{ $errorMessage }}</span>
        </div>
    @endif

    {{-- ── Form Header: Tanggal & Summary Bar ─────────────────── --}}
    <div class="card p-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            {{-- Tanggal Transaksi --}}
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-primary-container/15 flex items-center justify-center shrink-0">
                    <svg class="h-5 w-5 text-on-primary-container" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div>
                    <p class="font-sans text-body-sm text-on-surface-v mb-1">Tanggal Transaksi</p>
                    <input type="date"
                           wire:model.live="date"
                           id="transaction-date"
                           max="{{ date('Y-m-d') }}"
                           class="input-field py-2 font-mono text-label-md">
                </div>
            </div>

            {{-- Summary Totals (Real-time) --}}
            <div class="flex items-center gap-4 sm:gap-6 flex-wrap">
                <div class="text-center">
                    <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wide">Total Titip</p>
                    <p class="font-mono font-bold text-stat-value text-on-surface" wire:key="total-deposited">
                        {{ number_format($totalDeposited) }}
                    </p>
                    <p class="font-mono text-label-sm text-on-surface-v">pcs</p>
                </div>
                <div class="w-px h-10 bg-outline-v/40 hidden sm:block"></div>
                <div class="text-center">
                    <p class="font-mono text-label-sm text-tertiary uppercase tracking-wide">Total Laku</p>
                    <p class="font-mono font-bold text-stat-value text-tertiary" wire:key="total-sold">
                        {{ number_format($totalSold) }}
                    </p>
                    <p class="font-mono text-label-sm text-on-surface-v">pcs</p>
                </div>
                <div class="w-px h-10 bg-outline-v/40 hidden sm:block"></div>
                <div class="text-center">
                    <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wide">Total Sisa</p>
                    <p class="font-mono font-bold text-stat-value text-on-surface-v" wire:key="total-remaining">
                        {{ number_format($totalRemaining) }}
                    </p>
                    <p class="font-mono text-label-sm text-on-surface-v">pcs</p>
                </div>
                <div class="w-px h-10 bg-outline-v/40 hidden sm:block"></div>
                <div class="text-center">
                    <p class="font-mono text-label-sm text-primary-container uppercase tracking-wide">Produk Diisi</p>
                    <p class="font-mono font-bold text-stat-value text-primary-container" wire:key="filled-count">
                        {{ $filledRowsCount }}
                    </p>
                    <p class="font-mono text-label-sm text-on-surface-v">item</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Column Headers (Desktop only) ─────────────────────── --}}
    <div class="hidden md:grid md:grid-cols-12 gap-3 px-5 py-2">
        <div class="col-span-5">
            <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Produk</p>
        </div>
        <div class="col-span-2 text-center">
            <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">
                Titip <span class="text-outline normal-case">(pcs)</span>
            </p>
        </div>
        <div class="col-span-2 text-center">
            <p class="font-mono text-label-sm text-tertiary uppercase tracking-wider">
                Laku <span class="text-outline normal-case">(pcs)</span>
            </p>
        </div>
        <div class="col-span-2 text-center">
            <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">
                Sisa <span class="text-outline normal-case">(auto)</span>
            </p>
        </div>
        <div class="col-span-1"></div>
    </div>

    {{-- ── Product Rows ─────────────────────────────────────────── --}}
    {{-- DESIGN.md: card dengan rounded-xl, shadow-card --}}
    <div class="space-y-3">
        @forelse($rows as $productId => $row)
            <div class="card p-4 transition-all duration-150 {{ $row['deposited_qty'] > 0 ? 'ring-1 ring-primary-container/40 bg-primary-container/3' : '' }}"
                 wire:key="row-{{ $productId }}-{{ $resetKey }}">

                <div class="flex flex-col md:grid md:grid-cols-12 md:items-center gap-4 md:px-1">
                    
                    {{-- Product Info (Col 5 on Desktop) --}}
                    <div class="flex items-center justify-between md:justify-start gap-3 md:col-span-5">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 md:h-9 md:w-9 rounded-lg bg-surface-low flex items-center justify-center shrink-0">
                                <span class="font-sans font-bold text-label-md text-on-surface-v">
                                    {{ strtoupper(substr($row['name'], 0, 2)) }}
                                </span>
                            </div>
                            <div class="min-w-0">
                                <p class="font-sans font-semibold text-body-sm text-on-surface truncate">
                                    {{ $row['name'] }}
                                </p>
                                @if($row['category'])
                                    <span class="font-mono text-label-sm text-on-surface-v bg-surface-high px-1.5 py-0.5 rounded-md mt-0.5 inline-block">
                                        {{ $row['category'] }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Mobile only: Sell-through % badge --}}
                        @if($row['deposited_qty'] > 0)
                            @php $pct = round(($row['sold_qty'] / $row['deposited_qty']) * 100); @endphp
                            <span class="md:hidden badge {{ $pct >= 80 ? 'badge-success' : ($pct >= 50 ? 'badge-warning' : 'badge-critical') }}">
                                {{ $pct }}%
                            </span>
                        @endif
                    </div>

                    {{-- Inputs Grid: 3 cols (Titip, Laku, Sisa) morphing to direct md:grid children --}}
                    <div class="grid grid-cols-3 gap-3 md:contents flex-1">
                        
                        {{-- Deposited Qty (Jumlah Titip) --}}
                        <div class="flex flex-col items-center gap-1 md:col-span-2">
                            <p class="font-mono text-label-sm text-on-surface-v md:hidden text-center">Titip</p>
                            <div class="flex justify-center w-full">
                                <input type="number"
                                       wire:model.live.debounce.300ms="rows.{{ $productId }}.deposited_qty"
                                       wire:key="input-dep-{{ $productId }}-{{ $resetKey }}"
                                       id="deposited-{{ $productId }}"
                                       min="0"
                                       class="w-full md:w-20 text-center input-field py-1.5 font-mono text-label-md appearance-none [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none focus:ring-primary-container/40 focus:border-primary-container">
                            </div>
                        </div>

                        {{-- Sold Qty (Jumlah Laku) --}}
                        <div class="flex flex-col items-center gap-1 md:col-span-2">
                            <p class="font-mono text-label-sm text-tertiary md:hidden text-center">Laku</p>
                            <div class="flex justify-center w-full">
                                <input type="number"
                                       wire:model.live.debounce.300ms="rows.{{ $productId }}.sold_qty"
                                       wire:key="input-sold-{{ $productId }}-{{ $resetKey }}"
                                       id="sold-{{ $productId }}"
                                       min="0"
                                       max="{{ $row['deposited_qty'] }}"
                                       class="w-full md:w-20 text-center input-field py-1.5 font-mono text-label-md appearance-none [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none focus:ring-tertiary/40 focus:border-tertiary {{ $row['sold_qty'] > 0 ? 'border-tertiary/40' : '' }}">
                            </div>
                        </div>

                        {{-- Remaining Qty (Sisa) --}}
                        <div class="flex flex-col items-center gap-1 relative md:col-span-2">
                            <p class="font-mono text-label-sm text-on-surface-v md:hidden text-center">Sisa</p>
                            <div class="flex justify-center w-full">
                                <div class="w-full md:w-20 text-center px-2 py-1.5 rounded-xl field-readonly font-mono text-label-md border border-outline-v/20 {{ $row['remaining_qty'] > 0 ? 'text-status-warning' : 'text-on-surface-v' }} flex items-center justify-center h-9"
                                     title="Sisa barang (dihitung otomatis)">
                                    {{ $row['remaining_qty'] }}
                                </div>
                            </div>
                        </div>

                        {{-- Desktop Only: Progress Bar Indicator --}}
                        <div class="hidden md:flex md:col-span-1 items-center justify-center">
                            @if($row['deposited_qty'] > 0)
                                @php
                                    $pct = $row['deposited_qty'] > 0
                                        ? round(($row['sold_qty'] / $row['deposited_qty']) * 100)
                                        : 0;
                                    $barColor = $pct >= 80 ? 'bg-status-success'
                                        : ($pct >= 50 ? 'bg-status-warning' : 'bg-status-critical');
                                @endphp
                                <div class="flex flex-col items-center gap-1">
                                    <span class="font-mono text-label-sm text-on-surface-v">{{ $pct }}%</span>
                                    <div class="h-8 w-1.5 bg-surface-high rounded-full overflow-hidden rotate-180" title="{{ $pct }}% laku">
                                        <div class="w-full rounded-full transition-all duration-300 {{ $barColor }}" style="height: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="card p-10 text-center">
                <svg class="h-12 w-12 text-outline mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <p class="font-sans font-semibold text-body-md text-on-surface">Tidak ada produk aktif</p>
                <p class="font-sans text-body-sm text-on-surface-v mt-1">
                    Tambahkan produk aktif terlebih dahulu di menu
                    <a href="{{ route('products.index') }}" class="text-primary-container hover:underline font-medium">Master Data Produk</a>.
                </p>
            </div>
        @endforelse
    </div>

    {{-- ── Sticky Action Bar ────────────────────────────────────── --}}
    @if(!empty($rows))
        <div class="sticky bottom-0 z-30 -mx-4 sm:-mx-6 lg:-mx-8">
            <div class="bg-surface-card/90 backdrop-blur-md border-t border-outline-v/20 shadow-modal px-4 sm:px-6 lg:px-8 py-3">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3">

                    {{-- Summary mini --}}
                    <div class="flex items-center gap-4">
                        <p class="font-mono text-label-md text-on-surface-v">
                            <span class="font-bold text-on-surface">{{ $filledRowsCount }}</span> produk diisi
                        </p>
                        <span class="text-outline-v">·</span>
                        <p class="font-mono text-label-md text-tertiary">
                            <span class="font-bold">{{ number_format($totalSold) }}</span> pcs laku
                        </p>
                        <span class="text-outline-v hidden sm:inline">·</span>
                        <p class="font-mono text-label-md text-on-surface-v hidden sm:block">
                            Sisa: <span class="font-bold {{ $totalRemaining > 0 ? 'text-status-warning' : '' }}">{{ number_format($totalRemaining) }}</span> pcs
                        </p>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center gap-3">
                        <button type="button"
                                wire:click="resetForm"
                                wire:confirm="Reset semua input ke 0?"
                                class="btn-secondary py-2">
                            Reset
                        </button>

                        <button type="button"
                                wire:click="submit"
                                wire:loading.attr="disabled"
                                wire:loading.class="opacity-60 cursor-not-allowed"
                                id="btn-simpan-transaksi"
                                class="{{ $isEditMode ? 'bg-blue-600 hover:bg-blue-700' : 'bg-amber-500 hover:bg-amber-600' }} text-white px-6 py-2.5 rounded-full font-semibold flex items-center justify-center gap-2 transition-all shadow-sm min-w-[140px] w-full sm:w-auto">
                            {{-- Normal state --}}
                            <span wire:loading.remove wire:target="submit" class="flex items-center gap-2">
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/>
                                </svg>
                                {{ $isEditMode ? 'Perbarui Transaksi' : 'Simpan Transaksi' }}
                            </span>
                            {{-- Loading state --}}
                            <span wire:loading wire:target="submit" class="flex items-center gap-2">
                                <svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Menyimpan...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>

@push('scripts')
<script>
    document.addEventListener('keydown', function(e) {
        // Shortcut: Ctrl+S or Cmd+S to Save
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            const btn = document.getElementById('btn-simpan-transaksi');
            if (btn && !btn.disabled) {
                btn.click();
            }
            return;
        }
        
        // Arrow Keys Navigation for Inputs
        if (e.target.tagName === 'INPUT' && e.target.type === 'number') {
            let isDeposited = e.target.id.startsWith('deposited-');
            let isSold = e.target.id.startsWith('sold-');
            
            if (!isDeposited && !isSold) return;
            
            let selector = isDeposited ? 'input[id^="deposited-"]' : 'input[id^="sold-"]';
            let inputs = Array.from(document.querySelectorAll(selector));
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
            } else if (e.key === 'ArrowRight' && isDeposited) {
                // Navigasi horizontal dari Titip ke Laku
                let nextInput = e.target.closest('.grid').querySelector('input[id^="sold-"]');
                if (nextInput) {
                    e.preventDefault();
                    nextInput.focus();
                    nextInput.select();
                }
            } else if (e.key === 'ArrowLeft' && isSold) {
                // Navigasi horizontal dari Laku ke Titip
                let prevInput = e.target.closest('.grid').querySelector('input[id^="deposited-"]');
                if (prevInput) {
                    e.preventDefault();
                    prevInput.focus();
                    prevInput.select();
                }
            }
        }
    });
</script>
@endpush
