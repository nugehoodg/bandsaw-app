@extends('adminlte::page')

@section('title', 'Buat Invoice Penjualan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1>INVOICE PENJUALAN</h1>
    <div class="text-right">
        <h3 class="mb-0">No. {{ $nextInvoiceNumber }}</h3>
        <p class="text-muted mb-0">{{ date('d/m/Y H:i:s') }}</p>
    </div>
</div>
@stop

@section('content')
<form action="{{ route('invoices.store') }}" method="POST" id="invoice-form">
    @csrf
    <div class="row">
        <!-- Customer Info -->
        <div class="col-md-7">
            <div class="card h-100 elevation-2">
                <div class="card-body">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Nama Customer:</label>
                        <div class="col-sm-8">
                            <input type="text" name="customer_name" class="form-control" required
                                placeholder="Input Nama Customer">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Alamat:</label>
                        <div class="col-sm-8">
                            <textarea name="customer_address" class="form-control" rows="2" placeholder="Input Alamat"
                                required></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Nomor Handphone:</label>
                        <div class="col-sm-8">
                            <input type="text" name="customer_phone" class="form-control" placeholder="Input No HP"
                                required>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="col-md-5">
            <div class="card h-100 elevation-2">
                <div class="card-body">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Pembayaran:</label>
                        <div class="col-sm-8">
                            <select name="payment_method" class="form-control">
                                <option value="Tunai">Tunai</option>
                                <option value="Transfer">Transfer</option>
                                <option value="Kredit">Kredit</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Tanggal:</label>
                        <div class="col-sm-8">
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Status:</label>
                        <div class="col-sm-8">
                            <div class="custom-control custom-checkbox pt-2">
                                <input class="custom-control-input" type="checkbox" id="is_paid" name="is_paid"
                                    value="1">
                                <label for="is_paid" class="custom-control-label">Lunas</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- List Barang Left Section -->
        <div class="col-md-8">
            <div class="card elevation-2">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h3 class="card-title">List Barang</h3>
                    <button type="button" class="btn btn-sm btn-outline-secondary ml-auto" id="reset-form">Reset
                        Form</button>
                </div>
                <div class="card-body p-0" style="min-height: 300px;">
                    <table class="table table-bordered table-striped mb-0" id="item-table">
                        <thead class="bg-dark">
                            <tr>
                                <th>Jenis</th>
                                <th>P (m)</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="item-list">
                            <!-- Items added here -->
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">GRAND TOTAL: <span id="grand-total">Rp 0</span></h4>
                        <div class="btn-group">
                            <button type="submit" class="btn btn-success">Cetak & Simpan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tambah Barang Right Section -->
        <div class="col-md-4">
            <div class="card elevation-3 border-primary">
                <div class="card-header bg-primary">
                    <h3 class="card-title">Tambah Barang</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>No. Stock (Pilih Kayu):</label>
                        <select id="plank-selector" class="form-control select2">
                            <option value="">-- Pilih Kayu --</option>
                            @foreach($planks as $plank)
                                <option value="{{ $plank->id }}" data-type="{{ $plank->type }}"
                                    data-length="{{ $plank->length }}" data-stock="{{ $plank->quantity }}">
                                    Stock #{{ $plank->id }} - {{ $plank->type }} ({{ $plank->length }}m) - Sisa:
                                    {{ $plank->quantity }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jenis:</label>
                        <input type="text" id="temp-type" class="form-control" readonly bg-light>
                    </div>
                    <div class="form-group">
                        <label>Panjang (m):</label>
                        <input type="text" id="temp-length" class="form-control" readonly bg-light>
                    </div>
                    <div class="form-group">
                        <label>Harga Satuan:</label>
                        <input type="number" id="temp-price" class="form-control" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label>QTY:</label>
                        <input type="number" id="temp-qty" class="form-control" placeholder="1">
                        <small class="text-info" id="stock-hint"></small>
                    </div>
                    <button type="button" class="btn btn-primary btn-block py-3 mt-2" id="add-to-list">
                        <i class="fas fa-plus-circle mr-2"></i> TAMBAH (+)
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@stop

@push('css')
    <style>
        .elevation-2 {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .elevation-3 {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        #item-table th {
            color: white;
            font-weight: 500;
        }
    </style>
@endpush

@push('js')
    <script>
        $(document).ready(function () {
            let itemCount = 0;

            // Auto-fill when plank is selected
            $('#plank-selector').change(function () {
                let option = $(this).find(':selected');
                if (option.val()) {
                    $('#temp-type').val(option.data('type'));
                    $('#temp-length').val(option.data('length'));
                    $('#stock-hint').text('Stok tersedia: ' + option.data('stock'));
                } else {
                    $('#temp-type').val('');
                    $('#temp-length').val('');
                    $('#stock-hint').text('');
                }
            });

            // Add to list logic
            $('#add-to-list').click(function () {
                let plankId = $('#plank-selector').val();
                let type = $('#temp-type').val();
                let length = $('#temp-length').val();
                let price = $('#temp-price').val();
                let qty = $('#temp-qty').val();
                let stock = $('#plank-selector').find(':selected').data('stock');

                if (!plankId || !price || !qty) {
                    Swal.fire('Error', 'Lengkapi data barang!', 'error');
                    return;
                }

                if (parseInt(qty) > parseInt(stock)) {
                    Swal.fire('Error', 'Stok tidak cukup!', 'error');
                    return;
                }

                let subtotal = price * qty;

                let row = `
                    <tr id="row-${itemCount}">
                        <td>
                            <input type="hidden" name="items[${itemCount}][plank_id]" value="${plankId}">
                            ${type}
                        </td>
                        <td>${length}</td>
                        <td>
                            <input type="hidden" name="items[${itemCount}][price]" value="${price}">
                            Rp ${new Intl.NumberFormat('id-ID').format(price)}
                        </td>
                        <td>
                            <input type="hidden" name="items[${itemCount}][quantity]" value="${qty}">
                            ${qty}
                        </td>
                        <td class="subtotal-val" data-val="${subtotal}">
                            Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm remove-row">Hapus</button>
                        </td>
                    </tr>
                `;

                $('#item-list').append(row);
                itemCount++;
                updateGrandTotal();

                // Clear temp fields
                $('#temp-price').val('');
                $('#temp-qty').val('1');
                $('#plank-selector').val('').trigger('change');
            });

            // Remove row
            $(document).on('click', '.remove-row', function () {
                $(this).closest('tr').remove();
                updateGrandTotal();
            });

            function updateGrandTotal() {
                let total = 0;
                $('.subtotal-val').each(function () {
                    total += parseFloat($(this).data('val'));
                });
                $('#grand-total').text('Rp ' + new Intl.NumberFormat('id-ID').format(total));
            }

            $('#reset-form').click(function () {
                location.reload();
            });

            $('#delete-selected').click(function () {
                $('#item-list').empty();
                updateGrandTotal();
            });

            $('#invoice-form').submit(function (e) {
                if ($('#item-list tr').length === 0) {
                    e.preventDefault();
                    Swal.fire('Error', 'Tambahkan minimal 1 barang ke dalam list!', 'error');
                }
            });
        });
    </script>
@endpush