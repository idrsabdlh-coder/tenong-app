<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettlementController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // === Master Data Produk ===
    // Resource routes: index, create, store, edit, update (tanpa show & destroy)
    // Destroy diganti dengan deactivate/activate agar data historis tetap valid.
    Route::resource('products', ProductController::class)
        ->except(['show']);

    // Custom actions: nonaktifkan & aktifkan produk
    Route::patch('products/{product}/deactivate', [ProductController::class, 'deactivate'])
        ->name('products.deactivate');
    Route::patch('products/{product}/activate', [ProductController::class, 'activate'])
        ->name('products.activate');

    // === Transaksi Harian (US-01) ===
    Route::get('/transactions', App\Livewire\DailyTransactionForm::class)->name('transactions.index');

    // === Setoran Harian (US-02) ===
    Route::get('/settlements', App\Livewire\DailySettlementForm::class)->name('settlements.index');
    Route::get('/sisa-tagihan', App\Livewire\SisaTagihanIndex::class)->name('sisa-tagihan');
    Route::get('/analitik-produsen', App\Livewire\ProducerDashboard::class)->name('producer.dashboard');

    // Report Export Routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
});

require __DIR__.'/auth.php';
