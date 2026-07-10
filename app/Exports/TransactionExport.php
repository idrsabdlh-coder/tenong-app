<?php

namespace App\Exports;

use App\Models\DailyTransaction;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TransactionExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function query()
    {
        return DailyTransaction::query()
            ->with('product')
            ->whereBetween('date', [$this->startDate, $this->endDate])
            ->orderBy('date', 'asc');
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Produk',
            'Kategori',
            'Titip (pcs)',
            'Laku (pcs)',
            'Sisa (pcs)',
            'Harga/pcs (Rp)',
            'Total Tagihan (Rp)',
        ];
    }

    public function map($transaction): array
    {
        $harga = $transaction->product->price ?? 0;
        $tagihan = $transaction->sold_qty * $harga;

        return [
            $transaction->date,
            $transaction->product->name ?? 'Produk Dihapus',
            $transaction->product->category ?? '-',
            $transaction->deposited_qty,
            $transaction->sold_qty,
            $transaction->remaining_qty,
            $harga,
            $tagihan,
        ];
    }
}
