# AI Agent Task Execution List: Tenong.id

## 🤖 AI Execution Rules (Strict Directives)
1. **Source of Truth:** Selalu merujuk pada `PRD.md` untuk aturan bisnis dan spesifikasi entitas.
2. **Architecture:** Terapkan **Service Pattern**. Jangan menulis logika bisnis (kalkulasi, validasi kompleks) di dalam Controller. Controller hanya menangani Request/Response.
3. **Validation:** Selalu gunakan `Form Requests` terpisah untuk validasi data.
4. **State Management:** Gunakan Livewire 3 untuk komponen reaktif (terutama form transaksi massal) dan Alpine.js untuk manipulasi UI/DOM sederhana.
5. **Database Naming:** Gunakan standar Laravel (tabel `snake_case` jamak, model `PascalCase` tunggal, kolom bahasa Inggris).
6. **Task Handling:** Selesaikan tugas secara berurutan. Jangan melompat ke fase berikutnya sebelum fase saat ini selesai dan ditandai `[x]`.

---

## 🚀 Phase 1: MVP Foundation & Database Setup
Fokus: Persiapan struktur dasar, autentikasi, dan master data.

- [x] **Task 1.1: Project Setup & Dependencies**
  - Pastikan instalasi Laravel 12 siap.
  - Install dan konfigurasi Livewire 3.
  - Install Tailwind CSS dan Alpine.js (via npm atau Laravel Breeze/Jetstream jika disepakati).
- [x] **Task 1.2: Database Migrations**
  - Buat migration untuk tabel `users` (kolom `role` enum: 'pedagang', 'produsen').
  - Buat migration untuk tabel `products` (`id`, `name`, `category`, `status`, `evaluation_start_date`).
  - Buat migration untuk tabel `daily_transactions` (`product_id`, `user_id`, `date`, `deposited_qty`, `sold_qty`, `remaining_qty`). Tambahkan *unique composite index* pada `product_id` + `date`.
  - Buat migration untuk tabel `daily_settlements` (`id`, `user_id`, `date`, `total_amount`, `receivable_balance`). Tambahkan *unique composite index* pada `user_id` + `date`.
- [x] **Task 1.3: Models & Relationships**
  - Buat Model `User`, `Product`, `DailyTransaction`, dan `DailySettlement`.
  - Definisikan relasi Eloquent:
    - `User` hasMany `DailyTransaction` & `DailySettlement`.
    - `Product` hasMany `DailyTransaction` & `QuotaHistory`.
- [x] **Task 1.4: Database Seeding**
  - Buat seeder untuk minimal 1 akun Pedagang dan 1 akun Produsen (gunakan nama dummy dari library Faker).
  - Buat *dummy data* minimal 10 produk untuk keperluan *testing*.
- [x] **Task 1.5: CRUD Product (Master Data)**
  - Buat `ProductService` untuk menangani logika bisnis produk.
  - Buat `ProductController` dan *Blade views* (atau Livewire component) untuk menampilkan, menambah, dan menonaktifkan produk.
  - Buat `StoreProductRequest` dan `UpdateProductRequest` untuk validasi.
  - (REVISI) Tambahkan kolom `price` (Harga) pada tabel products.
  - (REVISI) Integrasikan input Harga pada form Tambah dan Edit Produk.
  - (REVISI) Tambahkan fitur Hapus (Delete) produk di dalam form Edit Produk.

---

## ⚙️ Phase 2: Core Logic (Transactions & Settlements)
Fokus: Input transaksi harian pedagang dan perhitungan matematis inti.

- [x] **Task 2.1: Livewire Batch Transaction Form (US-01)**
  - Buat komponen Livewire `DailyTransactionForm`.
  - Tampilkan daftar produk aktif.
  - Sediakan input untuk `deposited_qty` dan `sold_qty`.
  - Buat properti *computed/real-time* di Livewire untuk menghitung `remaining_qty` secara otomatis tanpa *reload*.@
- [x] **Task 2.2: Transaction Validation & Service**
  - Buat `DailyTransactionService`.
  - Pastikan validasi berjalan: `sold_qty` <= `deposited_qty`.
  - Buat logika untuk menyimpan seluruh baris transaksi dalam satu kali eksekusi (*database transaction / batch insert*).
- [x] **Task 2.3: Daily Settlement Logic (US-02) - REVISI PER PRODUK**
  - Ubah UI Setoran: Buat input `uang_disetor` menjadi array untuk **setiap baris produk**, bukan satu input global.
  - Hitung piutang per produk = (Jumlah Laku * Harga) - Uang Disetor.
- [x] **Task 2.4: Interactive History & Edit (Date-Driven)**
  - Jadikan input tanggal di form Transaksi & Setoran reaktif (`wire:model.live="date"`).
  - Jika tanggal diubah, sistem harus mengambil dan menampilkan data transaksi/setoran di tanggal tersebut.
  - **Edit Mode:** Jika menampilkan data masa lalu, izinkan pengguna mengubah angka yang salah ketik. Ubah label tombol menjadi "Perbarui Data", lalu timpa (*update*) data lama di *database* dan kalkulasi ulang.
- [x] **Task 2.5: Sisa Tagihan (Debt Ledger)**
  - Buat halaman/modul khusus untuk memantau akumulasi tunggakan per produk.
  - Buat fitur "Lunasi" pada daftar tagihan tersebut.
  - Saat dilunasi, sistem mencetak rekor pembayaran di tanggal hari ini untuk memotong total Sisa Tagihan tersebut menjadi nol.

---

## 📈 Phase 3: Analytics & UI (Producer Dashboard)
Fokus: Visualisasi data untuk produsen dan UI/UX interaktif.

- [x] **Task 3.1: Producer Dashboard Setup (US-04)**
  - Buat *view* khusus dashboard produsen (pastikan *role middleware* diterapkan).
  - Install dan integrasikan `Chart.js`.
  - Tampilkan grafik tren penjualan dan komparasi kuota vs laku selama 30 hari terakhir.
- [x] **Task 3.2: Traffic Light Evaluation Indicator (US-03)**
  - Buat logika di Model `Product` atau `ProductService` untuk mengecek umur produk (berdasarkan `evaluation_start_date`).
  - Tampilkan *badge* "Masa Evaluasi" pada antarmuka jika umur <= 30 hari.
  - Buat indikator visual (Hijau/Kuning/Merah) berdasarkan rasio `sold_qty` terhadap `deposited_qty`.
- [x] **Task 3.3: Mobile Responsiveness Check (US-04)**
  - Pastikan seluruh tabel bisa di-scroll secara horizontal (`overflow-x-auto`) di layar HP.
  - Periksa layout "Grid" pada statistik (ubah dari `grid-cols-4` ke `grid-cols-2` atau `grid-cols-1` pada HP).
  - Pastikan tombol aksi dan input form tersusun rapi pada orientasi potret.

---

## 🛠️ Phase 4: Refinement & Micro-Innovations
Fokus: Fitur pelaporan data dan optimasi *user experience*.

- [x] **Task 4.1: Report Export (PDF & Excel) (US-06)**
  - Install *library* `barryvdh/laravel-dompdf` untuk ekspor dokumen cetak (PDF).
  - Install *library* `maatwebsite/excel` untuk ekspor raw data (CSV/Excel) untuk kebutuhan akuntansi.
  - Buat *endpoint* dan tombol opsi unduhan rekap transaksi ke kedua format tersebut.
- [x] **Task 4.2: Keyboard Navigation & UX Optimization**
  - Buat skrip menggunakan Vanilla JS untuk navigasi *form* yang lebih efisien (misal: tombol panah untuk pindah kotak input, dan *shortcut* simpan).
- [ ] **Task 4.3: Final Testing & Bug Fixing**
  - Lakukan *end-to-end test* untuk siklus satu hari (Input titipan -> Laku -> Hitung Sisa -> Setor uang -> Hitung Piutang).
  - Periksa ulang batasan akses *role* pengguna.