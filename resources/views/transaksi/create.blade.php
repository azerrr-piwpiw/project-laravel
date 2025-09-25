@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@push('style')
<!-- CSS Libraries -->
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet"
    href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
@endpush

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Tambah Transaksi</h1>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="table-barang">
                            <thead class="text-center">
                                <tr>
                                    <th>Pilih</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Stok</th>
                                    <th>Harga Jual</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                @foreach($barang as $b)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="barang_id[]" value="{{ $b->id }}">
                                    </td>
                                    <td>{{ $b->kode_barang }}</td>
                                    <td>{{ $b->nama_barang }}</td>
                                    <td>{{ $b->stok }}</td>
                                    <td>Rp {{ number_format($b->harga_jual,0,',','.') }}</td>
                                    <td>
                                        <input type="number" name="jumlah[]" value="1" min="1" class="form
control form-control-sm" style="width: 80px; margin: auto;">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 text-right">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<!-- Bootstrap & DataTables -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#table-barang').DataTable();
    });
</script>
@endpush