<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DailyTransaction;
use App\Models\Product;
use App\Exports\TransactionExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Tampilkan form filter laporan
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Export ke Excel
     */
    public function exportExcel(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $fileName = 'Laporan_Transaksi_' . $request->start_date . '_sd_' . $request->end_date . '.xlsx';
        return Excel::download(new TransactionExport($request->start_date, $request->end_date), $fileName);
    }

    /**
     * Export ke PDF
     */
    public function exportPdf(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'product_id' => 'nullable|exists:products,id'
        ]);

        $query = DailyTransaction::with('product')
            ->whereBetween('date', [$request->start_date, $request->end_date])
            ->orderBy('date', 'asc');

        $productName = 'Semua Produk';
        if ($request->product_id) {
            $query->where('product_id', $request->product_id);
            $product = Product::find($request->product_id);
            $productName = $product ? $product->name : 'Produk Tidak Ditemukan';
        }

        $transactions = $query->get();

        $pdf = Pdf::loadView('reports.laporan-pdf', [
            'transactions' => $transactions,
            'startDate' => $request->start_date,
            'endDate' => $request->end_date,
            'productName' => $productName
        ]);

        $fileName = 'Laporan_Transaksi_' . $request->start_date . '_sd_' . $request->end_date . '.pdf';
        
        return $pdf->download($fileName);
    }
}
