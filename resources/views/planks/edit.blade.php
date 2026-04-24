@extends('adminlte::page')

@section('title', 'Ubah Papan')

@section('content_header')
    <h1>Ubah Papan</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Perbarui Informasi Papan</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('planks.update', $plank->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Jenis</label>
                <input 
                    type="text" 
                    name="type" 
                    class="form-control"
                    value="{{ $plank->type }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Panjang (m)</label>
                <input 
                    type="number" 
                    name="length" 
                    class="form-control"
                    value="{{ $plank->length }}"
                    step="0.01"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Lebar (m)</label>
                <input 
                    type="number" 
                    name="width" 
                    class="form-control"
                    value="{{ $plank->width }}"
                    step="0.01"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Tebal (m)</label>
                <input 
                    type="number" 
                    name="thickness" 
                    class="form-control"
                    value="{{ $plank->thickness }}"
                    step="0.01"
                >
            </div>

            <div class="mb-3">
                <label>Jumlah</label>
                <input 
                    type="number" 
                    name="quantity" 
                    class="form-control"
                    value="{{ $plank->quantity }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Tanggal Produksi</label>
                <input 
                    type="date" 
                    name="production_date" 
                    class="form-control"
                    value="{{ $plank->production_date }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Catatan</label>
                <textarea 
                    name="notes" 
                    class="form-control"
                    rows="4"
                >{{ $plank->notes }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('planks.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>

@stop