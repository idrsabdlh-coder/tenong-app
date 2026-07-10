<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('products.index') }}" class="btn-icon">
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="font-sans font-bold text-headline-md text-on-surface tracking-tight">
                    Edit Produk
                </h1>
                <p class="font-mono text-label-md text-on-surface-v mt-0.5">
                    {{ $product->name }}
                    <span class="text-outline">&nbsp;#{{ $product->id }}</span>
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-2xl mx-auto space-y-4">

        {{-- ── Error Flash ────────────────────────────────────────── --}}
        @if(session('error'))
            <div class="flex items-start gap-3 px-4 py-3 rounded-xl
                        bg-error/10 border border-error/30">
                <svg class="h-5 w-5 text-error shrink-0 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/>
                </svg>
                <p class="font-sans text-body-sm text-error">{{ session('error') }}</p>
            </div>
        @endif

        {{-- ── Warning: Produk Inactive ──────────────────────────── --}}
        @if(!$product->isActive())
            <div class="flex items-start gap-3 px-4 py-3 rounded-xl
                        bg-status-warning/10 border border-status-warning/30 text-on-primary-container">
                <svg class="h-5 w-5 text-status-warning shrink-0 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <p class="font-sans font-semibold text-body-sm">Produk Tidak Aktif</p>
                    <p class="font-sans text-body-sm mt-0.5">
                        Produk ini tidak tampil di form transaksi harian. Aktifkan kembali di halaman daftar atau ubah status di bawah.
                    </p>
                </div>
            </div>
        @endif

        {{-- ── Form Card ─────────────────────────────────────────── --}}
        <div class="card overflow-hidden">

            {{-- Form Header --}}
            <div class="px-6 py-4 border-b border-outline-v/20 bg-surface-low">
                <p class="font-sans text-body-sm text-on-surface-v">
                    Perbarui informasi produk. Kolom bertanda <span class="text-error font-semibold">*</span> wajib diisi.
                </p>
            </div>

            <form method="POST"
                  action="{{ route('products.update', $product) }}"
                  id="form-edit-product"
                  class="px-6 py-6 space-y-5">
                @csrf
                @method('PATCH')

                {{-- Nama Produk --}}
                <div>
                    <label for="name" class="input-label">
                        Nama Produk <span class="text-error">*</span>
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $product->name) }}"
                           placeholder="Contoh: Krupuk Udang Besar 250gr"
                           required
                           autofocus
                           class="input-field {{ $errors->has('name') ? 'border-error focus:border-error focus:ring-error/30' : '' }}">
                    @error('name')
                        <p class="mt-1.5 font-sans text-body-sm text-error flex items-center gap-1">
                            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="category" class="input-label">
                        Kategori <span class="font-normal text-outline">(opsional)</span>
                    </label>
                    <input type="text"
                           id="category"
                           name="category"
                           list="category-list"
                           value="{{ old('category', $product->category) }}"
                           placeholder="Contoh: krupuk, stick, keripik..."
                           class="input-field {{ $errors->has('category') ? 'border-error' : '' }}">
                    <datalist id="category-list">
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}">
                        @endforeach
                    </datalist>
                    @error('category')
                        <p class="mt-1.5 font-sans text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga Satuan --}}
                <div
                    x-data="{
                        displayValue: '{{ old('price', $product->price) > 0 ? number_format(old('price', $product->price), 0, ',', '.') : '' }}',
                        rawValue: '{{ old('price', $product->price) }}',
                        format(val) {
                            let num = String(val).replace(/\D/g, '');
                            return num ? new Intl.NumberFormat('id-ID').format(parseInt(num)) : '';
                        },
                        handleInput(e) {
                            let raw = e.target.value.replace(/\D/g, '');
                            this.rawValue = raw || '0';
                            this.displayValue = this.format(raw);
                        }
                    }"
                >
                    <label for="price" class="input-label">
                        Harga Satuan <span class="text-error">*</span>
                        <span class="font-normal text-outline">(Rp/pcs)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <span class="font-mono text-label-md text-on-surface-v font-semibold">Rp</span>
                        </div>
                        <input type="hidden" name="price" :value="rawValue">
                        <input type="text"
                               id="price"
                               inputmode="numeric"
                               x-model="displayValue"
                               @input="handleInput($event)"
                               placeholder="0"
                               class="w-full pl-12 input-field font-mono {{ $errors->has('price') ? 'border-error' : '' }}">
                    </div>
                    @error('price')
                        <p class="mt-1.5 font-sans text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="input-label">
                        Status <span class="text-error">*</span>
                    </label>
                    <select id="status"
                            name="status"
                            class="input-field {{ $errors->has('status') ? 'border-error' : '' }}">
                        <option value="active"   {{ old('status', $product->status) === 'active'   ? 'selected' : '' }}>
                            ✅  Aktif — Tampil di form transaksi harian
                        </option>
                        <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>
                            ⛔  Tidak Aktif — Disembunyikan dari transaksi
                        </option>
                    </select>
                    @error('status')
                        <p class="mt-1.5 font-sans text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal Evaluasi --}}
                <div>
                    <label for="evaluation_start_date" class="input-label">
                        Tanggal Mulai Evaluasi <span class="font-normal text-outline">(opsional)</span>
                    </label>
                    <input type="date"
                           id="evaluation_start_date"
                           name="evaluation_start_date"
                           value="{{ old('evaluation_start_date', $product->evaluation_start_date?->format('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}"
                           class="input-field {{ $errors->has('evaluation_start_date') ? 'border-error' : '' }}">
                    @error('evaluation_start_date')
                        <p class="mt-1.5 font-sans text-body-sm text-error">{{ $message }}</p>
                    @enderror

                    {{-- Preview Status Evaluasi --}}
                    @if($product->isInEvaluationPeriod())
                        <div class="mt-2 flex items-center gap-2 p-3 rounded-xl bg-status-warning/8 border border-status-warning/25">
                            <span class="badge badge-evaluation shrink-0">Masa Evaluasi</span>
                            <p class="font-mono text-label-sm text-on-primary-container">
                                Dimulai {{ $product->evaluation_start_date->format('d M Y') }}
                                · {{ $product->evaluation_start_date->diffInDays(now()) }} hari berlalu dari 30 hari
                            </p>
                        </div>
                    @elseif($product->evaluation_start_date)
                        <div class="mt-2 flex items-center gap-2 p-3 rounded-xl bg-tertiary/8 border border-tertiary/25">
                            <span class="badge badge-success shrink-0">Selesai</span>
                            <p class="font-mono text-label-sm text-on-tertiary-container">
                                Evaluasi selesai {{ $product->evaluation_start_date->addDays(30)->format('d M Y') }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Metadata --}}
                <div class="p-4 rounded-xl bg-surface-low border border-outline-v/20">
                    <p class="font-mono text-label-sm text-on-surface-v space-y-0.5">
                        <span class="block">
                            Dibuat: <span class="text-on-surface">{{ $product->created_at->format('d M Y, H:i') }}</span>
                        </span>
                        <span class="block">
                            Diperbarui: <span class="text-on-surface">{{ $product->updated_at->format('d M Y, H:i') }}</span>
                        </span>
                    </p>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center justify-end gap-3 border-t border-outline-v/20 pt-5">
                    <a href="{{ route('products.index') }}" class="btn-secondary">
                        Batal
                    </a>
                    <button type="submit" id="btn-update-produk" class="btn-primary">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
        </div>

        {{-- ── Danger Zone: Hapus Produk ──────────────────────────── --}}
        <div class="card overflow-hidden border border-error/25">
            <div class="px-5 py-4 bg-error/5 border-b border-error/20 flex items-center gap-2">
                <svg class="h-4 w-4 text-error" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                </svg>
                <p class="font-sans font-semibold text-body-sm text-error">Zona Berbahaya</p>
            </div>
            <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="font-sans font-medium text-body-sm text-on-surface">Hapus Produk Secara Permanen</p>
                    <p class="font-sans text-body-sm text-on-surface-v mt-0.5">
                        Tindakan ini tidak dapat diurungkan. Produk yang memiliki riwayat transaksi tidak dapat dihapus.
                    </p>
                </div>
                <form method="POST"
                      action="{{ route('products.destroy', $product) }}"
                      id="form-delete-product"
                      onsubmit="return confirm('Hapus produk &quot;{{ addslashes($product->name) }}&quot; secara permanen? Tindakan ini TIDAK DAPAT diurungkan.')"
                      class="shrink-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            id="btn-hapus-produk"
                            class="btn-danger flex items-center gap-2 w-full sm:w-auto justify-center">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
                        </svg>
                        Hapus Produk
                    </button>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
