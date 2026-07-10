<div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">

    {{-- ── Page Header ──────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="font-sans font-bold text-headline-md text-on-surface">
                Sisa Tagihan
            </h1>
            <p class="font-sans text-body-sm text-on-surface-v mt-0.5">
                Pantau sisa hutang setoran ke Produsen dan lakukan pembayaran.
            </p>
        </div>
        <div class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-card border border-outline-v/30 shrink-0">
            <svg class="h-4 w-4 text-on-surface-v" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span class="font-mono text-label-md text-piutang-accent font-bold">
                Total: Rp {{ number_format($totalGlobalDebt, 0, ',', '.') }}
            </span>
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

    {{-- ── Tabel Rekap Sisa Tagihan ────────────────────────────────── --}}
    <div class="card overflow-hidden">
        {{-- Card Header --}}
        <div class="px-5 py-4 bg-surface-low border-b border-outline-v/20 flex items-center justify-between">
            <h2 class="font-sans font-semibold text-body-md text-on-surface">
                Daftar Tagihan Belum Lunas
            </h2>
            @if($products->isNotEmpty())
                <span class="badge badge-warning">{{ $products->count() }} produk</span>
            @else
                <span class="badge badge-success">Semua Lunas</span>
            @endif
        </div>

        @if($products->isNotEmpty())
            {{-- ── Desktop Header ────────────────────────────────────── --}}
            <div class="hidden md:grid md:grid-cols-12 gap-2 px-5 py-2.5 bg-surface-low/50 border-b border-outline-v/10">
                <div class="col-span-3">
                    <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Produk</p>
                </div>
                <div class="col-span-2 text-center">
                    <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Laku Kumulatif</p>
                </div>
                <div class="col-span-2 text-right">
                    <p class="font-mono text-label-sm text-primary uppercase tracking-wider">Tagihan Produsen</p>
                </div>
                <div class="col-span-2 text-right">
                    <p class="font-mono text-label-sm text-tertiary uppercase tracking-wider">Sudah Dibayar</p>
                </div>
                <div class="col-span-3 text-right">
                    <p class="font-mono text-label-sm text-piutang-accent uppercase tracking-wider">Sisa Harus Dibayar</p>
                </div>
            </div>

            {{-- ── Product Rows ───────────────────────────────────────── --}}
            <div class="divide-y divide-outline-v/10">
                @foreach($products as $product)
                    <div class="flex flex-col md:grid md:grid-cols-12 md:items-center gap-3 md:gap-2 px-5 py-5 hover:bg-surface-low/30 transition-colors"
                         wire:key="tagihan-row-{{ $product->id }}">

                        {{-- Nama Produk --}}
                        <div class="md:col-span-3 flex items-center gap-2.5">
                            <div class="h-10 w-10 rounded-lg bg-surface-high flex items-center justify-center shrink-0 border border-outline-v/10">
                                <span class="font-mono text-label-sm text-on-surface-v font-bold">
                                    {{ strtoupper(substr($product->name, 0, 2)) }}
                                </span>
                            </div>
                            <div>
                                <p class="font-sans text-body-sm text-on-surface font-medium truncate">
                                    {{ $product->name }}
                                </p>
                                <p class="font-mono text-label-sm text-on-surface-v">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}/pcs
                                </p>
                            </div>
                        </div>

                        {{-- Mobile labels + Data Grid --}}
                        <div class="grid grid-cols-2 md:contents gap-x-4 gap-y-3">

                            {{-- Laku Kumulatif (pcs) --}}
                            <div class="md:col-span-2 flex flex-col items-start md:items-center justify-center">
                                <p class="font-mono text-label-sm text-on-surface-v md:hidden">Laku Kumulatif</p>
                                <span class="font-mono text-label-md text-on-surface-v">{{ $product->total_sold }} pcs</span>
                            </div>

                            {{-- Total Tagihan --}}
                            <div class="md:col-span-2 flex flex-col items-start md:items-end justify-center">
                                <p class="font-mono text-label-sm text-primary md:hidden">Tagihan Produsen</p>
                                <span class="font-mono text-label-md text-primary">
                                    Rp {{ number_format($product->expected, 0, ',', '.') }}
                                </span>
                            </div>

                            {{-- Sudah Dibayar --}}
                            <div class="md:col-span-2 flex flex-col items-start md:items-end justify-center">
                                <p class="font-mono text-label-sm text-tertiary md:hidden">Sudah Dibayar</p>
                                <span class="font-mono text-label-md text-tertiary">
                                    Rp {{ number_format($product->actual, 0, ',', '.') }}
                                </span>
                            </div>

                            {{-- Sisa Harus Dibayar & Aksi --}}
                            <div class="col-span-2 md:col-span-3 flex flex-col md:flex-row items-end justify-end gap-3 mt-2 md:mt-0">
                                <p class="font-mono text-label-sm text-piutang-accent md:hidden w-full text-left">Sisa Harus Dibayar</p>
                                
                                <div class="flex items-center gap-3 w-full md:w-auto justify-between md:justify-end">
                                    <span class="font-mono text-label-lg font-bold text-piutang-accent">
                                        Rp {{ number_format($product->debt, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                            
                            {{-- Input & Button Bayar --}}
                            <div class="col-span-2 md:col-span-12 flex items-center justify-end gap-2 mt-2 pt-3 border-t border-dashed border-outline-v/20 md:border-t-0 md:pt-0 md:mt-1">
                                <div class="flex flex-col sm:flex-row items-center gap-2 w-full md:w-auto">
                                    <div class="relative w-full md:w-40">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-on-surface-v font-mono text-label-sm">Rp</span>
                                        </div>
                                        <input
                                            type="text"
                                            inputmode="numeric"
                                            wire:model.live.debounce.300ms="paymentAmounts.{{ $product->id }}"
                                            placeholder="Nominal..."
                                            class="w-full pl-9 pr-3 py-1.5 input-field font-mono text-label-sm border-piutang-accent/30 focus:border-piutang-accent focus:ring-piutang-accent/20 text-right bg-surface-low"
                                        >
                                    </div>
                                    <button
                                        type="button"
                                        wire:click="bayarSetoran({{ $product->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="bayarSetoran({{ $product->id }})"
                                        class="bg-status-success hover:bg-green-600 text-white px-4 py-1.5 rounded-lg font-sans font-semibold text-label-md flex items-center justify-center gap-1.5 transition-colors shadow-sm whitespace-nowrap w-full sm:w-auto"
                                    >
                                        <span wire:loading.remove wire:target="bayarSetoran({{ $product->id }})">
                                            Bayar
                                        </span>
                                        <span wire:loading wire:target="bayarSetoran({{ $product->id }})" class="flex items-center gap-1">
                                            <svg class="animate-spin h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                            </svg>
                                        </span>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Empty State --}}
            <div class="px-5 py-12 text-center">
                <div class="h-16 w-16 bg-status-success/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="h-8 w-8 text-status-success" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <p class="font-sans font-semibold text-body-md text-on-surface">Tidak Ada Tunggakan</p>
                <p class="font-sans text-body-sm text-on-surface-v mt-1">
                    Wah, hebat! Semua setoran Anda ke Produsen sudah lunas.
                </p>
            </div>
        @endif
    </div>
</div>
