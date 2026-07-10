<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-sans font-bold text-headline-md text-on-surface tracking-tight">
                    Setoran Harian
                </h1>
                <p class="font-sans text-body-sm text-on-surface-v mt-0.5">
                    US-02: Rekonsiliasi uang tunai &amp; Buku Besar Piutang
                </p>
            </div>
            {{-- Link kembali ke Transaksi --}}
            <a href="{{ route('transactions.index') }}"
               class="btn-secondary shrink-0 flex items-center gap-2">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
                </svg>
                Kembali ke Transaksi
            </a>
        </div>
    </x-slot>

    <livewire:daily-settlement-form />
</x-app-layout>
