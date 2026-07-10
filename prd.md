# Product Requirements Document (PRD)
**Project** : Tenong.id — Sistem Pencatatan & Pelaporan Kemitraan Titip Jual
**Tujuan** : Mendigitalisasi siklus titip jual, penjualan, sisa, dan setoran harian UMKM agar presisi, transparan, dan mendukung keputusan produksi berbasis data.
**Stakeholders** : Pedagang retail (Fajar Snack), Produsen pemasok, Tim Pengembang, Dosen Pengampu Pengembangan Website Lanjut.
**Tech Stack** : Laravel 12 (Herd), Blade + Tailwind CSS + Alpine.js, Livewire 3, MySQL/SQLite, Chart.js.

---

## 🧩 1. Latar Belakang & Problem Statement
Fajar Snack beroperasi dengan sistem *tenongan* (Kemitraan Titip Jual) sejak 2012: pedagang tidak memiliki stok sendiri, melainkan menerima titipan harian dari produsen dan menyetorkan hasil penjualan beserta sisa barang keesokan harinya. Dengan skala 70 jenis produk dan estimasi 1.000–1.500 pcs terjual per hari, pencatatan manual di buku tulis menimbulkan masalah berikut:

1. Pencatatan rekonsiliasi manual (titipan, laku, sisa) rentan kesalahan hitung.
2. Proses setor terhambat kelangkaan uang kembalian pecahan kecil (Rp200–Rp300), yang sering hilang jejaknya.
3. Risiko penumpukan Barang Sisa (BS) tinggi saat kuota harian dialihkan secara mendadak.
4. Evaluasi kelayakan produk baru lambat karena murni mengandalkan observasi manual (±30 hari).
5. Visibilitas kuota titipan fluktuatif dan tidak transparan.

## 🎯 2. Tujuan & Sasaran Produk

| Sasaran | Deskripsi |
| :--- | :--- |
| **Akurasi Data** | Eliminasi *human error* pada rekonsiliasi matematis (Titipan - Terjual = Sisa). |
| **Transparansi Keuangan** | Selisih kembalian tercatat abadi sebagai "Buku Besar Piutang", bukan dibulatkan. |
| **Visibilitas Produksi** | Produsen dapat melihat tren penjualan historis secara *real-time*. |
| **Efisiensi Waktu** | Memangkas waktu rekap harian secara signifikan melalui *batch input*. |

## 👥 3. Persona Pengguna
* **Pedagang (Pengguna Harian):** Membutuhkan antarmuka input yang sangat cepat, minim ketikan, kalkulasi matematis otomatis, dan laporan setoran yang transparan.
* **Produsen (Pengguna Periodik):** Membutuhkan *dashboard* analitik dan tren data objektif untuk memandu keputusan penambahan/pengurangan kuota produksi.

## 🔭 4. Scope Batasan Sistem
**In Scope:**
* Pencatatan transaksi harian *batch* (titipan, terjual, sisa otomatis) per produk.
* Kalkulasi otomatis Buku Besar Piutang kembalian.
* *Dashboard* analitik tren penjualan & kuota historis.
* *Role-based access control* (Pedagang vs Produsen).

**Out of Scope:**
* Katalog produk berorientasi pelanggan/pembeli akhir.
* *Shopping cart, checkout, payment gateway*.
* Integrasi *marketplace* atau aplikasi pihak ketiga.

## ⚙️ 5. Functional Requirements (User Stories)

| ID | User Story | Acceptance Criteria | Prioritas |
| :--- | :--- | :--- | :--- |
| **US-01** | Sebagai pedagang, saya ingin mencatat titipan dan laku massal dalam satu sesi agar efisien. | *Form list* produk terpadu, waktu input cepat, kolom 'sisa' tidak bisa diedit manual (terkalkulasi otomatis). | Must |
| **US-02** | Sebagai pedagang, saya ingin sisa kembalian tercatat sebagai piutang agar uang tidak hilang. | Saldo piutang tampil terpisah, berakumulasi, dan terbawa ke laporan hari berikutnya. | Must |
| **US-03** | Sebagai produsen, saya butuh tren penjualan 30 hari untuk evaluasi produk baru. | Grafik tampil dengan *badge* "Masa Evaluasi" untuk produk berumur ≤ 30 hari. | Should |
| **US-04** | Sebagai produsen, saya ingin melihat riwayat kuota vs realisasi penjualan harian. | *Dashboard* menampilkan komparasi data historis per produk. | Should |
| **US-05** | Sebagai pedagang, saya butuh notifikasi jam setor harian. | *Alert* otomatis muncul di antarmuka pada jam yang ditentukan. | Could |
| **US-06** | Sebagai pedagang, saya ingin cetak setoran ke PDF untuk laporan fisik. | Tombol ekspor menghasilkan PDF terstruktur. | Could |

## 💡 6. Inovasi Kunci
1.  **Voice-to-Text Input (Micro-Innovation):** Pemanfaatan Web Speech API untuk input angka barang laku, memfasilitasi pedagang yang tangannya sibuk memegang barang dagangan.
2.  **Traffic Light Evaluasi:** Indikator visual pintar (Hijau/Kuning/Merah) berbasis komparasi rasio Laku vs Sisa.
3.  **Immutable Piutang Ledger:** Pencatatan selisih kembalian yang tidak dapat dihapus, menjamin integritas transaksi antar pihak.

## 🏛️ 7. Arsitektur Teknis (LLM Context Constraints)
*Bagian ini menjadi aturan wajib bagi AI Assistant dalam melakukan code-generation.*

1.  **Design Pattern:** Menggunakan arsitektur MVC bawaan Laravel yang dipertajam dengan **Service Pattern**. *Controller* harus dibuat setipis mungkin (hanya menerima *request* dan memanggil *view*/*response*). Seluruh logika bisnis (kalkulasi sisa, akumulasi piutang) wajib berada di dalam kelas `Services/`.
2.  **Frontend State Management:** Menggunakan **Livewire 3** untuk interaktivitas reaktif (seperti *real-time calculation* di *form* transaksi tanpa *reload*) dan **Alpine.js** untuk manipulasi DOM ringan (*modals, dropdowns, voice API triggers*).
3.  **Styling:** Utility-first dengan **Tailwind CSS**. Komponen UI wajib dipecah menjadi komponen Blade (`resources/views/components/`) agar *reusable* dan desain tetap *clean/futuristic*.
4.  **Database Strategy:** Memanfaatkan *Eloquent ORM* secara ketat. Validasi data *wajib* menggunakan `Form Requests` (jangan validasi *inline* di Controller).

## 🚀 8. Roadmap Implementasi Pengembangan
Untuk memastikan proses *coding* terarah, proyek dibagi ke dalam fase berikut:

* **Phase 1 (MVP Foundation):** Setup Laravel, *Migration* & *Seeding* struktur *database*, *Role-based Auth* sederhana, Manajemen Data Produk (CRUD).
* **Phase 2 (Core Logic):** Pengembangan *Form* Transaksi Harian (Livewire), Kalkulasi otomatis (Titipan - Laku = Sisa), Kalkulasi Piutang Setoran. Implementasi US-01 & US-02.
* **Phase 3 (Analytics & UI):** Pembuatan *Dashboard* Produsen (Chart.js), Indikator Evaluasi, *Responsive Styling* untuk *mobile view*.
* **Phase 4 (Refinement):** Fitur ekspor PDF, Integrasi Web Speech API, *Testing & Bug fixing*.

## 📊 9. Spesifikasi Data & Aturan Bisnis Kritis
**Skema Entitas Inti (Singular PascalCase)**
* `Product`: `id`, `name`, `status`, `evaluation_start_date`
* `DailyTransaction`: `id`, `product_id`, `user_id`, `date`, `deposited_qty` (titipan), `sold_qty` (laku), `remaining_qty` (sisa)
* `DailySettlement`: `id`, `date`, `total_amount`, `receivable_balance` (piutang)
* `User`: `id`, `name`, `email`, `role` (pedagang/produsen)

**Aturan Bisnis (Strict Rules):**
1.  `remaining_qty` = `deposited_qty` - `sold_qty`. *Field* ini bersifat *readonly* di antarmuka pengguna.
2.  `sold_qty` **tidak boleh** melebihi `deposited_qty`. AI harus menambahkan validasi ini di `Form Request`.
3.  Sistem menganut prinsip 1 entitas produk hanya memiliki 1 *record* transaksi per hari (*Unique Constraint: product_id + date*).
4.  Data *receivable_balance* pada penyelesaian setoran bersifat kumulatif dan tidak boleh dibulatkan sepihak.

## 📖 10. Glosarium
* **Kemitraan Titip Jual:** Istilah modern dan membumi untuk menggantikan istilah akuntansi 'konsinyasi'. Menggambarkan sistem di mana produsen menitipkan barang dan pedagang menyetorkan hasil berdasarkan barang yang laku.
* **BS (Barang Sisa):** Produk yang tidak habis terjual pada hari tersebut dan ditarik kembali oleh produsen.
* **Buku Besar Piutang:** Catatan akumulatif dari selisih uang kembalian pecahan kecil yang tidak terselesaikan pada hari penyetoran.
* **Masa Evaluasi:** Periode pengamatan 30 hari kalender sejak `evaluation_start_date` untuk menilai metrik penerimaan pasar terhadap produk baru.