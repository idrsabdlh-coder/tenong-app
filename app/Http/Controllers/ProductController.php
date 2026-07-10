<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Injeksi ProductService via Constructor Injection.
     * Controller tidak mengandung logika bisnis — hanya orkestrasi request/response.
     *
     * PRD Section 7: "Controller harus dibuat setipis mungkin
     * (hanya menerima request dan memanggil view/response)"
     */
    public function __construct(
        protected readonly ProductService $productService
    ) {}

    /**
     * GET /products
     * Tampilkan daftar semua produk dengan pencarian & filter status.
     */
    public function index(Request $request): View
    {
        $products = $this->productService->getAllProducts(
            search: $request->get('search'),
            status: $request->get('status'),
            sort:   $request->get('sort'),
        );

        return view('products.index', compact('products'));
    }

    /**
     * GET /products/create
     * Tampilkan form untuk membuat produk baru.
     */
    public function create(): View
    {
        $categories = $this->productService->getExistingCategories();

        return view('products.create', compact('categories'));
    }

    /**
     * POST /products
     * Simpan produk baru. Validasi sudah ditangani oleh StoreProductRequest.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->productService->createProduct($request->validated());

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * GET /products/{product}/edit
     * Tampilkan form edit produk.
     */
    public function edit(Product $product): View
    {
        $categories = $this->productService->getExistingCategories();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * PATCH /products/{product}
     * Update data produk. Validasi sudah ditangani oleh UpdateProductRequest.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->productService->updateProduct($product, $request->validated());

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * PATCH /products/{product}/deactivate
     * Nonaktifkan produk (soft-deactivate, bukan delete).
     *
     * Alasan tidak pakai DELETE: data transaksi historis harus tetap valid.
     * Cascade delete pada foreign key akan menghapus daily_transactions terkait.
     */
    public function deactivate(Product $product): RedirectResponse
    {
        $this->productService->deactivateProduct($product);

        return redirect()
            ->route('products.index')
            ->with('success', "Produk \"{$product->name}\" berhasil dinonaktifkan.");
    }

    /**
     * PATCH /products/{product}/activate
     * Aktifkan kembali produk yang sedang inactive.
     */
    public function activate(Product $product): RedirectResponse
    {
        $this->productService->activateProduct($product);

        return redirect()
            ->route('products.index')
            ->with('success', "Produk \"{$product->name}\" berhasil diaktifkan.");
    }

    /**
     * DELETE /products/{product}
     * Hapus produk secara permanen.
     *
     * Guard: jika produk memiliki riwayat transaksi, tidak diizinkan dihapus
     * (cukup nonaktifkan saja) agar integritas data historis terjaga.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;

        // Guard: tolak penghapusan jika ada data transaksi yang merujuk ke produk ini
        if ($product->dailyTransactions()->exists()) {
            return redirect()
                ->route('products.edit', $product)
                ->with('error', "Produk \"{$name}\" tidak dapat dihapus karena memiliki riwayat transaksi. Gunakan fitur Nonaktifkan.");
        }

        $this->productService->deleteProduct($product);

        return redirect()
            ->route('products.index')
            ->with('success', "Produk \"{$name}\" berhasil dihapus.");
    }
}
