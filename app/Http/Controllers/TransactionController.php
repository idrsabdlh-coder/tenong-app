<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * GET /transactions
     * Halaman utama input transaksi harian (US-01).
     * Semua logika berada di Livewire component DailyTransactionForm.
     * Controller ini hanya menyajikan halaman wrapper.
     */
    public function index(): View
    {
        return view('transactions.index');
    }
}
