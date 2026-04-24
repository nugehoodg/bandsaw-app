@extends('adminlte::page')

@section('title', 'Cek Data Invoice')

@section('content_header')
    <h1>Daftar Invoice Penjualan</h1>
@stop

@section('content')
<div class="card elevation-2">
    <div class="card-header bg-dark">
        <h3 class="card-title">Data Seluruh Invoice</h3>
        <div class="card-tools d-flex">
            <form action="{{ route('invoices.report') }}" method="GET" target="_blank" class="form-inline mr-3">
                <div class="input-group input-group-sm">
                    <input type="date" name="from_date" class="form-control mr-1" required title="Dari Tanggal">
                    <input type="date" name="to_date" class="form-control mr-2" required title="Sampai Tanggal">
                    <button type="submit" class="btn btn-sm btn-info">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>
                </div>
            </form>
            <a href="{{ route('invoices.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Buat Invoice Baru
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped" id="invoice-table">
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoices as $invoice)
                <tr>
                    <td><strong>{{ $invoice->invoice_number }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($invoice->date)->format('d/m/Y') }}</td>
                    <td>{{ $invoice->customer_name }}</td>
                    <td>Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
                    <td>
                        @if($invoice->is_paid)
                            <span class="badge badge-success">Lunas</span>
                        @else
                            <span class="badge badge-warning">Belum Lunas</span>
                        @endif
                    </td>
                    <td>{{ $invoice->payment_method }}</td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus invoice ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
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

            @if(session('error'))
                Swal.fire('Error!', "{{ session('error') }}", 'error');
            @endif
        }

        $('#invoice-table').DataTable({
            "order": [[ 1, "desc" ]],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
            }
        });
    });

    function confirmDelete(id) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Invoice yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#delete-form-' + id).submit();
                }
            });
        } else {
            if (confirm('Apakah Anda yakin ingin menghapus invoice ini?')) {
                $('#delete-form-' + id).submit();
            }
        }
    }
</script>
@endpush
