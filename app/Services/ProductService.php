<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductService
{
    /**
     * Ambil semua produk dengan pagination, pencarian, filter status, & sorting.
     * Digunakan di ProductController::index()
     *
     * @param string|null $search
     * @param string|null $status  filter 'active'|'inactive'|null (semua)
     * @param string|null $sort    kunci pengurutan (lihat switch di bawah)
     * @param int         $perPage
     */
    public function getAllProducts(
        ?string $search  = null,
        ?string $status  = null,
        ?string $sort    = null,
        int     $perPage = 15
    ): LengthAwarePaginator {
        $query = Product::query()
            ->withSum(['dailyTransactions as total_sold'], 'sold_qty')
            ->withSum(['dailyTransactions as total_titip'], 'deposited_qty')
            ->when($search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('category', 'like', "%{$s}%"))
            ->when($status, fn ($q, $s) => $q->where('status', $s));

        // Terapkan pengurutan berdasarkan pilihan user
        match ($sort) {
            'terlama'         => $query->orderBy('id', 'asc'),
            'harga_tertinggi' => $query->orderBy('price', 'desc')->orderBy('id', 'desc'),
            'harga_terendah'  => $query->orderBy('price', 'asc')->orderBy('id', 'desc'),
            'nama_az'         => $query->orderBy('name', 'asc'),
            default           => $query->latest(), // 'terbaru' atau kosong → created_at DESC
        };

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Simpan produk baru ke database.
     * Dipanggil dari ProductController::store() setelah validasi oleh StoreProductRequest.
     *
     * PRD Section 7: "Seluruh logika bisnis wajib berada di dalam kelas Services/"
     *
     * @param array $validated Data yang sudah divalidasi oleh StoreProductRequest
     */
    public function createProduct(array $validated): Product
    {
        return Product::create($validated);
    }

    /**
     * Update data produk yang sudah ada.
     * Dipanggil dari ProductController::update() setelah validasi oleh UpdateProductRequest.
     *
     * @param Product $product Instance produk yang akan diupdate
     * @param array $validated Data yang sudah divalidasi oleh UpdateProductRequest
     */
    public function updateProduct(Product $product, array $validated): Product
    {
        $product->update($validated);
        return $product->fresh();
    }

    /**
     * Nonaktifkan produk (ubah status ke 'inactive').
     *
     * Sesuai PRD: produk tidak di-DELETE tapi di-DEACTIVATE agar data historis
     * (daily_transactions) yang merujuk ke produk ini tetap valid dan tidak
     * terganggu oleh cascade delete.
     *
     * @param Product $product
     */
    public function deactivateProduct(Product $product): Product
    {
        $product->update(['status' => 'inactive']);
        return $product->fresh();
    }

    /**
     * Aktifkan kembali produk yang sedang inactive.
     *
     * @param Product $product
     */
    public function activateProduct(Product $product): Product
    {
        $product->update(['status' => 'active']);
        return $product->fresh();
    }

    /**
     * Hapus produk secara permanen dari database.
     * HANYA boleh dipanggil jika produk tidak memiliki riwayat transaksi.
     * Guard-check ada di ProductController::destroy().
     *
     * @param Product $product
     */
    public function deleteProduct(Product $product): bool
    {
        return $product->delete();
    }

    /**
     * Ambil semua kategori unik yang sudah ada di DB.
     * Digunakan sebagai datalist / autocomplete di form produk.
     */
    public function getExistingCategories(): array
    {
        return Product::query()
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->filter()
            ->values()
            ->toArray();
    }
}
