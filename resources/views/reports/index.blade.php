<x-app-layout>
    <x-slot name="header">
        <h2 class="font-sans font-bold text-xl sm:text-2xl text-on-surface leading-tight tracking-tight">
            {{ __('Laporan Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="bg-surface-card shadow-lg border border-outline-v/20 rounded-2xl overflow-hidden p-6 sm:p-8"
                 x-data="{
                    startDate: '{{ \Carbon\Carbon::now()->format("Y-m-d") }}',
                    endDate: '{{ \Carbon\Carbon::now()->format("Y-m-d") }}',
                    setHariIni() {
                        const today = new Date().toISOString().split('T')[0];
                        this.startDate = today;
                        this.endDate = today;
                    },
                    setBulanIni() {
                        const date = new Date();
                        const firstDay = new Date(date.getFullYear(), date.getMonth(), 1).toISOString().split('T')[0];
                        const lastDay = new Date(date.getFullYear(), date.getMonth() + 1, 0).toISOString().split('T')[0];
                        this.startDate = firstDay;
                        this.endDate = lastDay;
                    }
                 }"
            >
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-on-surface">Cetak Laporan</h2>
                    <p class="mt-1 text-on-surface-v text-sm">Pilih rentang tanggal untuk mengekspor rekapitulasi data transaksi.</p>
                </div>

                <div class="flex items-center gap-3 mb-6">
                    <button type="button" @click="setHariIni()" class="text-xs font-semibold px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition-colors">
                        Hari Ini
                    </button>
                    <button type="button" @click="setBulanIni()" class="text-xs font-semibold px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition-colors">
                        Bulan Ini
                    </button>
                </div>

                <form method="GET" action="{{ route('reports.pdf') }}" id="reportForm" class="space-y-6">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-on-surface mb-2">Mulai Tanggal</label>
                            <input type="date" id="start_date" name="start_date" x-model="startDate" required
                                   class="bg-surface-low border border-outline/30 text-on-surface text-sm rounded-xl focus:ring-amber-500 focus:border-amber-500 block w-full p-3 transition duration-200">
                        </div>
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-on-surface mb-2">Sampai Tanggal</label>
                            <input type="date" id="end_date" name="end_date" x-model="endDate" required
                                   class="bg-surface-low border border-outline/30 text-on-surface text-sm rounded-xl focus:ring-amber-500 focus:border-amber-500 block w-full p-3 transition duration-200">
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-4 pt-4 border-t border-outline-v/10">
                        <button type="submit" formaction="{{ route('reports.pdf') }}" class="w-full sm:w-auto bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white font-semibold rounded-xl px-6 py-2.5 shadow-md flex items-center justify-center gap-2 transform transition hover:-translate-y-0.5">
                            📄 Ekspor PDF
                        </button>
                        <button type="submit" formaction="{{ route('reports.excel') }}" class="w-full sm:w-auto bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-semibold rounded-xl px-6 py-2.5 shadow-md flex items-center justify-center gap-2 transform transition hover:-translate-y-0.5">
                            📊 Ekspor Excel
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
