<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-sans font-bold text-headline-md text-on-surface tracking-tight">
                    Input Transaksi Harian
                </h1>
                <p class="font-sans text-body-sm text-on-surface-v mt-0.5">
                    Catat Jumlah Titip & Laku untuk setiap produk hari ini
                </p>
            </div>

            {{-- Role indicator --}}
            @auth
                <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-surface-low border border-outline-v/30">
                    <svg class="h-4 w-4 text-on-surface-v" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                    <p class="font-mono text-label-md text-on-surface-v">
                        {{ auth()->user()->name }}
                        <span class="text-outline">·</span>
                        <span class="{{ auth()->user()->isPedagang() ? 'text-tertiary' : 'text-primary-container' }}">
                            {{ auth()->user()->isPedagang() ? 'Pedagang' : 'Produsen' }}
                        </span>
                    </p>
                </div>
            @endauth
        </div>
    </x-slot>

    {{--
        Komponen Livewire DailyTransactionForm di-mount di sini.
        Semua state & reaktivitas ditangani oleh Livewire — tidak ada JS manual.

        DESIGN.md: padding py-6 agar konsisten dengan halaman lain.
        Livewire @scripts/@styles sudah di-inject otomatis oleh @livewireScripts di app.blade.php.
    --}}
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">

        {{-- Petunjuk Penggunaan --}}
        <div class="mb-5 flex items-start gap-3 px-4 py-3 rounded-xl bg-primary-container/8 border border-primary-container/20">
            <svg class="h-5 w-5 text-primary shrink-0 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="font-sans font-semibold text-body-sm text-on-primary-container">Petunjuk Input Harian</p>
                <p class="font-sans text-body-sm text-on-surface-v mt-0.5">
                    Isi <span class="font-semibold">Jumlah Titip</span> dan <span class="font-semibold">Jumlah Laku</span> untuk setiap produk.
                    Kolom <span class="font-semibold">Sisa</span> dihitung otomatis. Tekan <span class="font-semibold">Simpan Transaksi</span> saat selesai.
                </p>
            </div>
        </div>

        {{-- Livewire Component --}}
        @livewire('daily-transaction-form')

    </div>
</x-app-layout>
