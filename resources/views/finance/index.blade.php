@extends('adminlte::page')

@section('title', 'Dashboard Finance')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Dashboard Keuangan</h1>
        <form action="{{ route('finance.index') }}" method="GET" class="form-inline">
            <div class="input-group">
                <input type="date" name="from_date" class="form-control form-control-sm mr-2" value="{{ $fromDate }}">
                <input type="date" name="to_date" class="form-control form-control-sm mr-2" value="{{ $toDate }}">
                <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            </div>
        </form>
    </div>
@stop

@section('content')
<div class="row">
    <!-- Info Boxes -->
    <div class="col-md-3">
        <div class="small-box bg-success elevation-2">
            <div class="inner">
                <h3>Rp {{ number_format($cashIn, 0, ',', '.') }}</h3>
                <p>Cash-In (Penjualan)</p>
            </div>
            <div class="icon"><i class="fas fa-hand-holding-usd"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="small-box bg-danger elevation-2">
            <div class="inner">
                <h3>Rp {{ number_format($cashOut, 0, ',', '.') }}</h3>
                <p>Cash-Out</p>
            </div>
            <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="small-box bg-warning elevation-2">
            <div class="inner">
                <h3>Rp {{ number_format($operational, 0, ',', '.') }}</h3>
                <p>Biaya Operasional</p>
            </div>
            <div class="icon"><i class="fas fa-tools"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="small-box {{ $netIncome >= 0 ? 'bg-info' : 'bg-secondary' }} elevation-2">
            <div class="inner">
                <h3>Rp {{ number_format($netIncome, 0, ',', '.') }}</h3>
                <p>Pendapatan Bersih (Net)</p>
            </div>
            <div class="icon"><i class="fas fa-balance-scale"></i></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <!-- Form Add Expense -->
        <div class="card card-primary card-outline elevation-2">
            <div class="card-header">
                <h3 class="card-title">Tambah Pengeluaran / Biaya</h3>
            </div>
            <form action="{{ route('finance.expenses.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category" class="form-control" required>
                            <option value="cash_out">Cash-Out</option>
                            <option value="operational">Biaya Operasional</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jenis / Deskripsi</label>
                        <input type="text" name="description" class="form-control" placeholder="Contoh: Listrik, Gaji, Solar" required>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label>Qty</label>
                                <input type="number" step="0.01" name="quantity" class="form-control" placeholder="0" required id="qty">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Harga Satuan</label>
                                <input type="number" name="price" class="form-control" placeholder="0" required id="price">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Catatan (Optional)</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-block">Simpan Pengeluaran</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <!-- List Expenses -->
        <div class="card elevation-2">
            <div class="card-header bg-dark">
                <h3 class="card-title">Daftar Pengeluaran ({{ \Carbon\Carbon::parse($fromDate)->format('d/m/y') }} - {{ \Carbon\Carbon::parse($toDate)->format('d/m/y') }})</h3>
                <div class="card-tools">
                    <a href="{{ route('finance.report', ['from_date' => $fromDate, 'to_date' => $toDate]) }}" target="_blank" class="btn btn-sm btn-info">
                        <i class="fas fa-print"></i> Cetak Rekapitulasi
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped" id="expense-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $item)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($item->date)->format('d/m/y') }}</td>
                            <td>
                                <span class="badge {{ $item->category == 'cash_out' ? 'badge-danger' : 'badge-warning' }}">
                                    {{ $item->category == 'cash_out' ? 'Cash-Out' : 'Operasional' }}
                                </span>
                            </td>
                            <td>{{ $item->description }} ({{ $item->quantity }} x {{ number_format($item->price, 0, ',', '.') }})</td>
                            <td>Rp {{ number_format($item->total_amount, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('finance.expenses.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data pengeluaran di rentang ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@push('js')
<script>
    $(document).ready(function() {
        if (typeof Swal !== 'undefined') {
            @if(session('success'))
                Swal.fire('Berhasil!', "{{ session('success') }}", 'success');
            @endif
        }

        $('#expense-table').DataTable({
            "order": [[ 0, "desc" ]],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
            }
        });
    });
</script>
@endpush
