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
                    Tambah Produk Baru
                </h1>
                <p class="font-sans text-body-sm text-on-surface-v mt-0.5">
                    Isi detail produk untuk master data
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-2xl mx-auto">
        <div class="card overflow-hidden">

            {{-- Form Header --}}
            <div class="px-6 py-4 border-b border-outline-v/20 bg-surface-low">
                <p class="font-sans text-body-sm text-on-surface-v">
                    Kolom bertanda <span class="text-error font-semibold">*</span> wajib diisi.
                </p>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('products.store') }}" id="form-create-product" class="px-6 py-6 space-y-5">
                @csrf

                {{-- Nama Produk --}}
                <div>
                    <label for="name" class="input-label">
                        Nama Produk <span class="text-error">*</span>
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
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
                        Kategori
                        <span class="font-normal text-outline">(opsional)</span>
                    </label>
                    <input type="text"
                           id="category"
                           name="category"
                           list="category-list"
                           value="{{ old('category') }}"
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
                    <p class="mt-1.5 font-mono text-label-sm text-on-surface-v">
                        Pilih dari daftar atau ketik kategori baru.
                    </p>
                </div>

                {{-- Harga Satuan --}}
                <div
                    x-data="{
                        displayValue: '{{ old('price', 0) > 0 ? number_format(old('price', 0), 0, ',', '.') : '' }}',
                        rawValue: '{{ old('price', 0) }}',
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
                        {{-- Hidden field yang dikirim ke server --}}
                        <input type="hidden" name="price" :value="rawValue">
                        {{-- Display field dengan format Rupiah --}}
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
                        <option value="active"   {{ old('status', 'active') === 'active'   ? 'selected' : '' }}>
                            ✅  Aktif — Tampil di form transaksi harian
                        </option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>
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
                        Tanggal Mulai Evaluasi
                        <span class="font-normal text-outline">(opsional)</span>
                    </label>
                    <input type="date"
                           id="evaluation_start_date"
                           name="evaluation_start_date"
                           value="{{ old('evaluation_start_date') }}"
                           max="{{ date('Y-m-d') }}"
                           class="input-field {{ $errors->has('evaluation_start_date') ? 'border-error' : '' }}">
                    @error('evaluation_start_date')
                        <p class="mt-1.5 font-sans text-body-sm text-error">{{ $message }}</p>
                    @enderror

                    {{-- Info box --}}
                    <div class="mt-2 flex items-start gap-2 p-3 rounded-xl bg-primary-container/8 border border-primary-container/20">
                        <svg class="h-4 w-4 text-primary shrink-0 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd"/>
                        </svg>
                        <p class="font-sans text-body-sm text-on-primary-container">
                            Badge <span class="badge badge-evaluation inline">Masa Evaluasi</span>
                            otomatis tampil di daftar produk jika ≤ 30 hari dari tanggal ini. (PRD US-03)
                        </p>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="border-t border-outline-v/20 pt-4">
                    {{-- Action Buttons --}}
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('products.index') }}" class="btn-secondary">
                            Batal
                        </a>
                        <button type="submit" id="btn-simpan-produk" class="btn-primary">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z"/>
                            </svg>
                            Simpan Produk
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
