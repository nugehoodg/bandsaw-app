@extends('adminlte::page')

@section('title', 'Detail Invoice')

@section('content_header')
    <h1>Detail Invoice #{{ $invoice->invoice_number }}</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Main content -->
            <div class="invoice p-3 mb-3 elevation-3 rounded">
                <!-- title row -->
                <div class="row">
                    <div class="col-12">
                        <h4>
                            <i class="fas fa-industry"></i> BANDSAW APP
                            <small class="float-right">Tanggal: {{ \Carbon\Carbon::parse($invoice->date)->format('d/m/Y') }}</small>
                        </h4>
                    </div>
                    <!-- /.col -->
                </div>
                <!-- info row -->
                <div class="row invoice-info">
                    <div class="col-sm-4 invoice-col">
                        Dari
                        <address>
                            <strong>Admin Bandsaw</strong><br>
                            Workshop Utama<br>
                            Indonesia<br>
                        </address>
                    </div>
                    <!-- /.col -->
                    <div class="col-sm-4 invoice-col">
                        Kepada
                        <address>
                            <strong>{{ $invoice->customer_name }}</strong><br>
                            {{ $invoice->customer_address ?? '-' }}<br>
                            Tlp: {{ $invoice->customer_phone ?? '-' }}
                        </address>
                    </div>
                    <!-- /.col -->
                    <div class="col-sm-4 invoice-col">
                        <b>No. Invoice:</b> {{ $invoice->invoice_number }}<br>
                        <b>Status:</b> 
                        @if($invoice->is_paid)
                            <span class="badge badge-success">Lunas</span>
                        @else
                            <span class="badge badge-warning">Belum Lunas</span>
                        @endif<br>
                        <b>Pembayaran:</b> {{ $invoice->payment_method }}
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->

                <!-- Table row -->
                <div class="row mt-4">
                    <div class="col-12 table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kayu / Papan</th>
                                    <th>Panjang (m)</th>
                                    <th>Qty</th>
                                    <th>Harga Satuan</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoice->items as $item)
                                <tr>
                                    <td>{{ $item->plank->type }} (Stock #{{ $item->plank->id }})</td>
                                    <td>{{ $item->plank->length }} m</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->

                <div class="row">
                    <!-- nominated columns -->
                    <div class="col-6">
                        <p class="lead">Catatan Tambahan:</p>
                        <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">
                            Terima kasih telah berlangganan di workshop kami. Semoga kayu kami membawa keberkahan bagi proyek Anda.
                        </p>
                    </div>
                    <!-- /.col -->
                    <div class="col-6">
                        <p class="lead">Ringkasan Pembayaran</p>

                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <th style="width:50%">Total Tagihan:</th>
                                    <td><h3 class="mb-0">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</h3></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->

                <!-- this row will not appear when printing -->
                <div class="row no-print mt-4">
                    <div class="col-12">
                        <button type="button" class="btn btn-default" onclick="window.print();"><i class="fas fa-print"></i> Cetak</button>
                        
                        <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST" id="delete-invoice-form" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger float-right ml-2" id="btn-delete-invoice">
                                <i class="fas fa-trash"></i> Hapus Invoice
                            </button>
                        </form>

                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary float-right">Kembali ke Daftar</a>
                    </div>
                </div>
            </div>
            <!-- /.invoice -->
        </div><!-- /.col -->
    </div><!-- /.row -->
</div><!-- /.container-fluid -->
@stop

@push('js')
<script>
    $(document).ready(function() {
        @if(session('print'))
            setTimeout(function() {
                window.print();
            }, 2000);
        @endif

        $('#btn-delete-invoice').click(function() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus Invoice ini?',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#delete-invoice-form')[0].submit();
                    }
                });
            } else {
                if (confirm('Apakah Anda yakin ingin menghapus invoice ini?')) {
                    $('#delete-invoice-form')[0].submit();
                }
            }
        });
    });
</script>
@endpush

@push('css')
<style>
    @media print {
        .no-print { display: none !important; }
        .main-footer { display: none !important; }
        .content-header { display: none !important; }
        .main-sidebar { display: none !important; }
    }
</style>
@endpush
