<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-sans font-bold text-headline-md text-on-surface tracking-tight">
                    Master Data Produk
                </h1>
                <p class="font-sans text-body-sm text-on-surface-v mt-0.5">
                    Kelola daftar produk aktif dan masa evaluasi
                </p>
            </div>
            <a href="{{ route('products.create') }}"
               id="btn-tambah-produk"
               class="btn-primary shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-11.25a.75.75 0 00-1.5 0v2.5h-2.5a.75.75 0 000 1.5h2.5v2.5a.75.75 0 001.5 0v-2.5h2.5a.75.75 0 000-1.5h-2.5v-2.5z" clip-rule="evenodd"/>
                </svg>
                Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-5">

        {{-- ── Flash Message ──────────────────────────────────── --}}
        @if (session('success'))
            <div class="flash-success"
                 x-data="{ show: true }" x-show="show"
                 x-init="setTimeout(() => show = false, 4000)"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">
                <svg class="h-5 w-5 text-tertiary shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- ── Search & Filter Bar ─────────────────────────────── --}}
        <div class="card p-4">
            <form method="GET" action="{{ route('products.index') }}"
                  class="flex flex-col sm:flex-row gap-3">

                {{-- Search --}}
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-outline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 0 5 11a6 6 0 0 0 12 0z"/>
                        </svg>
                    </span>
                    <input type="text"
                           id="search-produk"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama atau kategori..."
                           class="input-field pl-10 py-2.5">
                </div>

                {{-- Status Filter --}}
                <select name="status"
                        id="filter-status"
                        class="input-field py-2.5 sm:w-44">
                    <option value="">Semua Status</option>
                    <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>

                {{-- Sort --}}
                <select name="sort"
                        id="filter-sort"
                        class="input-field py-2.5 sm:w-48">
                    <option value="terbaru"         {{ request('sort', 'terbaru') === 'terbaru'         ? 'selected' : '' }}>🕐 Terbaru</option>
                    <option value="terlama"          {{ request('sort') === 'terlama'          ? 'selected' : '' }}>🕰 Terlama (ID ↑)</option>
                    <option value="harga_tertinggi"  {{ request('sort') === 'harga_tertinggi'  ? 'selected' : '' }}>💰 Harga Tertinggi</option>
                    <option value="harga_terendah"   {{ request('sort') === 'harga_terendah'   ? 'selected' : '' }}>💸 Harga Terendah</option>
                    <option value="nama_az"          {{ request('sort') === 'nama_az'          ? 'selected' : '' }}>🔤 Nama A–Z</option>
                </select>

                <button type="submit" class="btn-primary py-2.5">
                    Filter
                </button>

                @if(request()->hasAny(['search', 'status', 'sort']))
                    <a href="{{ route('products.index') }}" class="btn-secondary py-2.5 text-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- ── Summary Stats ───────────────────────────────────── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
            @php
                $totalAktif    = \App\Models\Product::active()->count();
                $totalInaktif  = \App\Models\Product::where('status','inactive')->count();
                $inEval        = \App\Models\Product::active()->get()->filter->isInEvaluationPeriod()->count();
            @endphp
            <div class="card p-4 sm:p-6">
                <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Total Produk</p>
                <p class="font-sans font-bold text-2xl sm:text-3xl text-on-surface mt-1">{{ $products->total() }}</p>
            </div>
            <div class="card p-4 sm:p-6">
                <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Aktif</p>
                <p class="font-sans font-bold text-2xl sm:text-3xl text-tertiary mt-1">{{ $totalAktif }}</p>
            </div>
            <div class="card p-4 sm:p-6">
                <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Tidak Aktif</p>
                <p class="font-sans font-bold text-2xl sm:text-3xl text-on-surface-v mt-1">{{ $totalInaktif }}</p>
            </div>
            <div class="card p-4 sm:p-6">
                <p class="font-mono text-label-sm text-on-surface-v uppercase tracking-wider">Masa Evaluasi</p>
                <p class="font-sans font-bold text-2xl sm:text-3xl text-primary-container mt-1">{{ $inEval }}</p>
            </div>
        </div>

        {{-- ── Product Table ───────────────────────────────────── --}}
        <div class="card overflow-hidden">
            @if($products->isEmpty())
                {{-- Empty State --}}
                <div class="flex flex-col items-center justify-center py-20 text-on-surface-v">
                    <div class="h-20 w-20 rounded-full bg-surface-high flex items-center justify-center mb-5">
                        <svg class="h-10 w-10 text-outline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <p class="font-sans font-semibold text-body-md text-on-surface">Belum ada produk</p>
                    <p class="font-sans text-body-sm text-on-surface-v mt-1 mb-5">
                        @if(request()->hasAny(['search','status']))
                            Tidak ada produk yang cocok dengan filter.
                        @else
                            Mulai dengan menambahkan produk pertama.
                        @endif
                    </p>
                    <a href="{{ route('products.create') }}" class="btn-primary">
                        + Tambah Produk Pertama
                    </a>
                </div>
            @else
                {{-- Table --}}
                <div class="w-full overflow-x-auto whitespace-nowrap">
                    <table class="data-table w-full">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="hidden sm:table-cell">Kategori</th>
                                <th>Harga</th>
                                <th class="hidden sm:table-cell">Status</th>
                                <th>Status Performa</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-v/10">
                            @foreach($products as $product)
                                <tr>
                                    {{-- Nama Produk --}}
                                    <td>
                                        <div class="flex items-center gap-3">
                                            {{-- Inisial avatar — warna amber --}}
                                            <div class="h-10 w-10 rounded-xl bg-primary-container/15 flex items-center justify-center shrink-0">
                                                <span class="font-sans font-bold text-label-md text-on-primary-container">
                                                    {{ strtoupper(substr($product->name, 0, 2)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-1.5">
                                                    <p class="font-sans font-semibold text-body-sm text-on-surface">{{ $product->name }}</p>
                                                    @if($product->is_under_evaluation)
                                                        <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full text-[10px] font-mono font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                                            ⏱ Evaluasi
                                                        </span>
                                                    @endif
                                                </div>
                                                <p class="font-mono text-label-sm text-on-surface-v">#{{ $product->id }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kategori --}}
                                    <td class="hidden sm:table-cell">
                                        @if($product->category)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-label-sm font-mono
                                                         bg-secondary/10 text-secondary-DEFAULT border border-secondary/20">
                                                {{ $product->category }}
                                            </span>
                                        @else
                                            <span class="text-outline font-mono text-label-sm">—</span>
                                        @endif
                                    </td>

                                    {{-- Harga --}}
                                    <td>
                                        <span class="font-mono text-label-md text-on-surface">
                                            @if($product->price > 0)
                                                Rp {{ number_format($product->price, 0, ',', '.') }}
                                            @else
                                                <span class="text-outline">—</span>
                                            @endif
                                        </span>
                                    </td>

                                    {{-- Status Badge --}}
                                    <td class="hidden sm:table-cell">
                                        @if($product->isActive())
                                            <span class="badge badge-success">
                                                <span class="h-1.5 w-1.5 rounded-full bg-status-success"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="badge badge-inactive">
                                                <span class="h-1.5 w-1.5 rounded-full bg-outline"></span>
                                                Tidak Aktif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Status Performa (Traffic Light) --}}
                                    <td>
                                        @php
                                            $tlStatus = $product->traffic_light_status;
                                            $ratio    = $product->sell_through_ratio;
                                            $hasTx    = ($product->total_titip ?? 0) > 0;
                                        @endphp

                                        @if(!$hasTx)
                                            {{-- Belum ada data transaksi --}}
                                            <span class="font-mono text-label-sm text-on-surface-v">—</span>
                                        @else
                                            <div class="flex flex-col gap-1.5">
                                                {{-- Traffic Light Badge --}}
                                                @if($tlStatus === 'green')
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-label-sm font-semibold bg-green-100 text-green-800 border border-green-200">
                                                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                                                        Bagus
                                                    </span>
                                                @elseif($tlStatus === 'yellow')
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-label-sm font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                                        Perhatian
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-label-sm font-semibold bg-red-100 text-red-800 border border-red-200">
                                                        <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                                        Kritis
                                                    </span>
                                                @endif

                                                {{-- Sell-through ratio bar --}}
                                                <div class="flex items-center gap-1.5">
                                                    <div class="flex-1 h-1.5 rounded-full bg-surface-high overflow-hidden max-w-[60px]">
                                                        <div class="h-full rounded-full transition-all
                                                            @if($tlStatus === 'green') bg-green-500
                                                            @elseif($tlStatus === 'yellow') bg-amber-400
                                                            @else bg-red-400 @endif"
                                                             style="width: {{ min(100, $ratio) }}%"></div>
                                                    </div>
                                                    <span class="font-mono text-[10px] text-on-surface-v">{{ $ratio }}%</span>
                                                </div>
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Action Buttons --}}
                                    <td class="text-right">
                                        <div class="flex items-center justify-end gap-2">

                                            {{-- Edit --}}
                                            <a href="{{ route('products.edit', $product) }}"
                                               id="btn-edit-{{ $product->id }}"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5
                                                      rounded-full text-label-sm font-medium
                                                      bg-surface-high text-on-surface-v border border-outline-v/30
                                                      hover:bg-surface-highest hover:text-on-surface
                                                      active:scale-95 transition-all duration-150">
                                                <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M2.695 14.763l-1.262 3.154a.5.5 0 00.65.65l3.155-1.262a4 4 0 001.343-.885L17.5 5.5a2.121 2.121 0 00-3-3L3.58 13.42a4 4 0 00-.885 1.343z"/>
                                                </svg>
                                                Edit
                                            </a>

                                            {{-- Toggle Aktif/Nonaktif --}}
                                            @if($product->isActive())
                                                <form method="POST"
                                                      action="{{ route('products.deactivate', $product) }}"
                                                      id="form-deactivate-{{ $product->id }}"
                                                      onsubmit="return confirm('Nonaktifkan produk ini? Produk tidak akan muncul di form transaksi.')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            id="btn-deactivate-{{ $product->id }}"
                                                            class="btn-danger py-1.5 px-3 text-label-sm">
                                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/>
                                                        </svg>
                                                        Nonaktifkan
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST"
                                                      action="{{ route('products.activate', $product) }}"
                                                      id="form-activate-{{ $product->id }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            id="btn-activate-{{ $product->id }}"
                                                            class="inline-flex items-center gap-1.5 px-3 py-1.5
                                                                   rounded-full text-label-sm font-medium
                                                                   bg-tertiary/10 text-tertiary border border-tertiary/20
                                                                   hover:bg-tertiary/20
                                                                   active:scale-95 transition-all duration-150">
                                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                                                        </svg>
                                                        Aktifkan
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($products->hasPages())
                    <div class="px-6 py-4 border-t border-outline-v/20">
                        {{ $products->links() }}
                    </div>
                @endif

                {{-- Footer info --}}
                <div class="px-6 py-3 border-t border-outline-v/10 bg-surface-low">
                    <p class="font-mono text-label-sm text-on-surface-v">
                        Menampilkan
                        <span class="font-semibold text-on-surface">{{ $products->firstItem() ?? 0 }}</span>
                        –
                        <span class="font-semibold text-on-surface">{{ $products->lastItem() ?? 0 }}</span>
                        dari
                        <span class="font-semibold text-on-surface">{{ $products->total() }}</span>
                        produk
                    </p>
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
