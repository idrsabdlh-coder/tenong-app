<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #666;
        }
        .info {
            margin-bottom: 15px;
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 2px 0;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }
        .data-table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .text-right {
            text-align: right !important;
        }
        .text-center {
            text-align: center !important;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Tenong.id - Laporan Transaksi Kemitraan</h1>
        <p>Rekapitulasi Penjualan & Titipan Barang</p>
    </div>

    <div class="info">
        <table border="0">
            <tr>
                <td width="15%"><strong>Periode</strong></td>
                <td width="2%">:</td>
                <td>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td><strong>Produk</strong></td>
                <td>:</td>
                <td>{{ $productName }}</td>
            </tr>
            <tr>
                <td><strong>Tgl Cetak</strong></td>
                <td>:</td>
                <td>{{ date('d/m/Y H:i:s') }}</td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="12%">Tanggal</th>
                <th>Produk</th>
                <th width="10%">Kategori</th>
                <th class="text-center" width="8%">Titip</th>
                <th class="text-center" width="8%">Laku</th>
                <th class="text-center" width="8%">Sisa</th>
                <th class="text-right" width="15%">Harga/pcs</th>
                <th class="text-right" width="15%">Total Tagihan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalTitip = 0;
                $totalLaku = 0;
                $totalSisa = 0;
                $totalTagihanGlobal = 0;
            @endphp
            @forelse($transactions as $tx)
                @php
                    $harga = $tx->product->price ?? 0;
                    $tagihan = $tx->sold_qty * $harga;

                    $totalTitip += $tx->deposited_qty;
                    $totalLaku += $tx->sold_qty;
                    $totalSisa += $tx->remaining_qty;
                    $totalTagihanGlobal += $tagihan;
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($tx->date)->format('d/m/Y') }}</td>
                    <td>{{ $tx->product->name ?? 'Produk Dihapus' }}</td>
                    <td>{{ $tx->product->category ?? '-' }}</td>
                    <td class="text-center">{{ $tx->deposited_qty }}</td>
                    <td class="text-center">{{ $tx->sold_qty }}</td>
                    <td class="text-center">{{ $tx->remaining_qty }}</td>
                    <td class="text-right">Rp {{ number_format($harga, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($tagihan, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px;">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if($transactions->isNotEmpty())
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">TOTAL KESELURUHAN:</th>
                <th class="text-center">{{ $totalTitip }}</th>
                <th class="text-center">{{ $totalLaku }}</th>
                <th class="text-center">{{ $totalSisa }}</th>
                <th></th>
                <th class="text-right">Rp {{ number_format($totalTagihanGlobal, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        <p>Dicetak oleh Sistem Tenong.id</p>
    </div>

</body>
</html>
