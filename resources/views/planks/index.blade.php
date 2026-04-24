@extends('adminlte::page')

@section('title', 'Papan')

@section('content_header')
<h1>Inventaris Papan</h1>
@stop

@section('content')

<a href="{{ route('planks.create') }}" class="btn btn-primary mb-3">
    Tambah Papan Baru
</a>

<table class="table table-bordered table-striped" id="plank-table">
    <thead class="bg-dark">
        <tr>
            <th>Jenis</th>
            <th>Panjang (m)</th>
            <th>Lebar (m)</th>
            <th>Tebal (m)</th>
            <th>Jumlah</th>
            <th>Tanggal Produksi</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($planks as $plank)
            <tr>
                <td>{{ $plank->type }}</td>
                <td>{{ $plank->length }}</td>
                <td>{{ $plank->width }}</td>
                <td>{{ $plank->thickness }}</td>
                <td>{{ $plank->quantity }}</td>
                <td>{{ $plank->production_date }}</td>
                <td>
                    <div class="btn-group">
                        <a href="{{ route('planks.edit', $plank->id) }}" class="btn btn-warning btn-sm">
                            Ubah
                        </a>

                        <form action="{{ route('planks.destroy', $plank->id) }}" method="POST"
                            id="delete-plank-{{ $plank->id }}" style="display:inline;">
                            @csrf
                            @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus papan ini?')">
                            Hapus
                        </button>
                    </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@stop

@push('js')
    <script>
        $(document).ready(function () {
            if (typeof Swal !== 'undefined') {
                @if(session('success'))
                    Swal.fire('Berhasil!', "{{ session('success') }}", 'success');
                @endif

                @if(session('error'))
                    Swal.fire('Error!', "{{ session('error') }}", 'error');
                @endif
            }

            $('#plank-table').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
                }
            });
        });

        function confirmDeletePlank(id) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Semua riwayat produksi untuk papan ini juga akan dihapus dan tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#delete-plank-' + id).submit();
                }
            });
        } else {
            if (confirm('Apakah Anda yakin ingin menghapus data papan ini?')) {
                $('#delete-plank-' + id).submit();
            }
        }
    }
    </script>
@endpush