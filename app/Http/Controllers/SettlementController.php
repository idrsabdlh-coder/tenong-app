<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettlementController extends Controller
{
    /**
     * Tampilkan form setoran harian.
     * PRD US-02: Pedagang mencatat setoran & piutang kembalian.
     *
     * Komponen Livewire yang dirender: DailySettlementForm
     * Arsitektur: Controller tipis — hanya menerima request & mengembalikan view.
     * Seluruh logika bisnis ada di SettlementService & DailySettlementForm.
     */
    public function index(): \Illuminate\View\View
    {
        return view('settlements.index');
    }
}
