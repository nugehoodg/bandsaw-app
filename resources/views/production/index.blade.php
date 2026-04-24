@extends('adminlte::page')

@section('title', 'Dashboard Produksi')

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Dashboard Produksi</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                    <li class="breadcrumb-item active">Produksi</li>
                </ol>
            </div>
        </div>
    </div>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Stats Cards -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info elevation-2">
                <div class="inner">
                    <h3>{{ $planks->count() }}</h3>
                    <p>Jenis Papan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success elevation-2">
                <div class="inner">
                    <h3>{{ $todayProduction }}</h3>
                    <p>Produksi Hari Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-plus-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Input Produksi -->
    <div class="card card-primary card-outline elevation-3">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit mr-1"></i>
                Catat Produksi Harian
            </h3>
        </div>
        <form action="{{ route('production.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="production_date">Tanggal Produksi</label>
                            <input type="date" 
                                   name="production_date" 
                                   id="production_date" 
                                   class="form-control" 
                                   value="{{ date('Y-m-d') }}"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped" id="production-table">
                        <thead>
                            <tr>
                                <th>Jenis Papan</th>
                                <th>Dimensi (P x L x T) dalam Meter</th>
                                <th>Stok Saat Ini</th>
                                <th style="width: 200px;">Tambah Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($planks as $plank)
                            <tr>
                                <td>
                                    <span class="badge badge-info">{{ $plank->type }}</span>
                                </td>
                                <td>
                                    {{ $plank->length }}m x {{ $plank->width }}m x {{ $plank->thickness ?? '-' }}m
                                </td>
                                <td>
                                    <strong>{{ $plank->quantity }}</strong>
                                </td>
                                <td>
                                    <input type="number" 
                                           name="production[{{ $plank->id }}][quantity]" 
                                           class="form-control form-control-sm" 
                                           placeholder="Jumlah"
                                           min="1">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save mr-1"></i> Simpan Catatan Produksi
                </button>
            </div>
        </form>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="card mt-4 elevation-2">
        <div class="card-header bg-light">
            <h3 class="card-title">Aktivitas Produksi Terbaru</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Papan</th>
                        <th>Jumlah Ditambahkan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentMovements as $movement)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($movement->date)->format('d M Y') }}</td>
                        <td>{{ $movement->plank->type }} ({{ $movement->plank->length }}m x {{ $movement->plank->width }}m)</td>
                        <td>
                            <span class="text-success font-weight-bold">+{{ $movement->quantity }}</span>
                        </td>
                        <td class="text-right">
                            <i class="fas fa-check-circle text-success"></i>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-3 text-muted">Belum ada aktivitas terbaru</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop

@push('css')
<style>
    .elevation-3 {
        box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
    }
    #production-table input:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0,123,255,.25);
    }
</style>
@endpush

@push('js')
<script>
    $(document).ready(function() {
        $('#production-table').DataTable({
            "paging": false,
            "info": false,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
            }
        });
    });
</script>
@endpush