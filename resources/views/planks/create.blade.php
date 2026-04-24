@extends('adminlte::page')

@section('content')

<form action="{{ route('planks.store') }}" method="POST">
    @csrf

    <input type="text" name="type" placeholder="Jenis" class="form-control mb-2" required>
    <input type="number" name="length" placeholder="Panjang (m)" class="form-control mb-2" step="0.01" required>
    <input type="number" name="width" placeholder="Lebar (m)" class="form-control mb-2" step="0.01" required>
    <input type="number" name="thickness" placeholder="Tebal (m)" class="form-control mb-2" step="0.01" required>
    <input type="number" name="quantity" placeholder="Jumlah" class="form-control mb-2" required>
    <input type="date" name="production_date" class="form-control mb-2" required>

    <textarea name="notes"
              class="form-control mb-2"
              placeholder="Catatan"></textarea>

    <button class="btn btn-success">
        Simpan
    </button>
</form>

@stop