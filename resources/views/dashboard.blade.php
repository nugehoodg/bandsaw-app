@extends('adminlte::page')

@section('title', 'Bandsaw Dashboard')

@section('content_header')
    <h1>Dashboard Utama</h1>
@stop

@section('content')
<div class="container-fluid">
    <!-- INFO BOXES -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-cubes"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Stok Papan</span>
                    <span class="info-box-number">{{ number_format($totalStock) }} <small>Lembar</small></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3 elevation-2">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Penjualan Bulan Ini</span>
                    <span class="info-box-number">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3 elevation-2">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-chart-line"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Laba Bersih Bulan Ini</span>
                    <span class="info-box-number">Rp {{ number_format($netProfit, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3 elevation-2">
                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-exclamation-triangle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Barang Stok Rendah</span>
                    <span class="info-box-number">{{ $lowStockItems->count() }} <small>Jenis</small></span>
                </div>
            </div>
        </div>
    </div>

    <!-- NOTIFICATIONS / ALERTS -->
    @if($lowStockItems->count() > 0)
    <div class="alert alert-warning alert-dismissible elevation-2">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
        <h5><i class="icon fas fa-exclamation-triangle"></i> Perhatian!</h5>
        Ada <strong>{{ $lowStockItems->count() }}</strong> jenis papan dengan stok di bawah 5 lembar. Segera lakukan produksi atau restock.
    </div>
    @endif

    <div class="row">
        <!-- LEFT COLUMN -->
        <div class="col-lg-8">
            <div class="card elevation-2">
                <div class="card-header border-transparent bg-dark">
                    <h3 class="card-title">Invoice Penjualan Terbaru</h3>
                    <div class="card-tools">
                        <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-info">Lihat Semua</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table m-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentInvoices as $inv)
                                <tr>
                                    <td><a href="{{ route('invoices.show', $inv->id) }}">{{ $inv->invoice_number }}</a></td>
                                    <td>{{ $inv->customer_name }}</td>
                                    <td>
                                        @if($inv->is_paid)
                                            <span class="badge badge-success">Lunas</span>
                                        @else
                                            <span class="badge badge-warning">Proses</span>
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($inv->total_amount, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card elevation-2">
                <div class="card-header bg-light">
                    <h3 class="card-title">Stok Papan Terbaru</h3>
                    <div class="card-tools">
                        <a href="{{ route('planks.index') }}" class="btn btn-sm btn-secondary">Inventaris</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Jenis</th>
                                <th>Ukuran (m)</th>
                                <th>Stok</th>
                                <th style="width: 40px">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPlanks as $plank)
                            <tr>
                                <td>{{ $plank->type }}</td>
                                <td>{{ $plank->length }} x {{ $plank->width }} x {{ $plank->thickness }}</td>
                                <td>{{ $plank->quantity }}</td>
                                <td>
                                    @if($plank->quantity > 10)
                                        <span class="badge bg-success">Aman</span>
                                    @elseif($plank->quantity > 0)
                                        <span class="badge bg-warning">Menipis</span>
                                    @else
                                        <span class="badge bg-danger">Habis</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN -->
        <div class="col-lg-4">
            <div class="card elevation-2">
                <div class="card-header bg-primary">
                    <h3 class="card-title">Aksi Cepat</h3>
                </div>
                <div class="card-body">
                    <a href="{{ route('invoices.create') }}" class="btn btn-app btn-block bg-success m-0 mb-3">
                        <i class="fas fa-file-invoice-dollar"></i> Buat Invoice Baru
                    </a>
                    <a href="{{ route('planks.create') }}" class="btn btn-app btn-block bg-info m-0 mb-3">
                        <i class="fas fa-plus"></i> Tambah Stok Papan
                    </a>
                    <a href="{{ route('production.index') }}" class="btn btn-app btn-block bg-warning m-0 mb-3">
                        <i class="fas fa-industry"></i> Input Hasil Produksi
                    </a>
                    <a href="{{ route('finance.index') }}" class="btn btn-app btn-block bg-dark m-0">
                        <i class="fas fa-chart-pie"></i> Laporan Keuangan
                    </a>
                </div>
            </div>

            <div class="info-box bg-gradient-info elevation-2">
                <span class="info-box-icon"><i class="fas fa-calendar-check"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Produksi Hari Ini</span>
                    <span class="info-box-number">{{ number_format($todayProduction) }} <small>Lembar</small></span>
                    <div class="progress">
                        <div class="progress-bar" style="width: 70%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@push('css')
<style>
    .btn-app {
        height: auto !important;
        padding: 15px !important;
        font-size: 14px !important;
    }
    .info-box {
        min-height: 100px;
    }
</style>
@endpush