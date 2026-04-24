<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Keuangan {{ $fromDate }} - {{ $toDate }}</title>
    <style>
        body { font-family: 'Arial', sans-serif; color: #333; margin: 0; padding: 20px; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .summary-box { margin-top: 20px; border: 2px solid #333; padding: 10px; display: inline-block; min-width: 300px; }
        .summary-item { display: flex; justify-content: space-between; padding: 3px 0; border-bottom: 1px dashed #ccc; }
        .net-total { font-size: 16px; font-weight: bold; margin-top: 5px; }
        .section-title { font-size: 14px; font-weight: bold; margin-top: 25px; background: #eee; padding: 5px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Cetak Laporan</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; margin-left: 10px;">Tutup</button>
    </div>

    <div class="header">
        <h1>REKAPITULASI KEUANGAN</h1>
        <p>Workshop Bandsaw</p>
        <p>Periode: {{ \Carbon\Carbon::parse($fromDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($toDate)->format('d/m/Y') }}</p>
    </div>

    <div class="summary-box">
        <div class="summary-item">
            <span>Total Cash-In (Penjualan):</span>
            <span>Rp {{ number_format($totalCashIn, 0, ',', '.') }}</span>
        </div>
        <div class="summary-item">
            <span>Total Cash-Out:</span>
            <span>(Rp {{ number_format($totalCashOut, 0, ',', '.') }})</span>
        </div>
        <div class="summary-item">
            <span>Total Biaya Operasional:</span>
            <span>(Rp {{ number_format($totalOperational, 0, ',', '.') }})</span>
        </div>
        <div class="summary-item net-total">
            <span>SALDO AKHIR (NET):</span>
            <span>Rp {{ number_format($totalCashIn - ($totalCashOut + $totalOperational), 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="section-title">RINCIAN CASH-IN (PENJUALAN)</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Invoice</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>Total Amout</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cashIn as $index => $invoice)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ \Carbon\Carbon::parse($invoice->date)->format('d/m/Y') }}</td>
                <td>{{ $invoice->customer_name }}</td>
                <td>Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">RINCIAN PENGELUARAN (CASH-OUT & OPERASIONAL)</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
                <th>Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses->sortBy('date') as $index => $expense)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}</td>
                <td>{{ $expense->category == 'cash_out' ? 'Cash-Out' : 'Operasional' }}</td>
                <td>{{ $expense->description }}</td>
                <td>Rp {{ number_format($expense->total_amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 40px; text-align: right;">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
        <br><br><br>
        <p>( ____________________ )</p>
        <p>Manajer Keuangan</p>
    </div>
</body>
</html>
