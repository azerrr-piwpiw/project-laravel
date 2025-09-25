@extends('layouts.app')
    <!-- //pindahkan folder transaksi ke luar -->
@section('title', 'Data Transaksi')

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
            <h1>Data Transaksi</h1>
        </div>

        <div class="row mt-2 mb-4">
            <div class="col-12">
                <a href="{{ route('transaksi.create') }}" class="btn btn-primary mr-2 mb-2">
                    <i class="fas fa-plus"></i> Tambah Transaksi
                </a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-transaksi">
                        <thead class="text-center">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Detail Barang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($transaksi as $index => $t)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $t->tanggal }}</td>
                                <td>Rp {{ number_format($t->total,0,',','.') }}</td>
                                <td>
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($t->detail as $d)
                                        <li>
                                            {{ $d->barang->nama_barang }}
                                            ({{ $d->jumlah }} x Rp {{ number_format($d->harga,0,',','.') }})
                                            = <b>Rp {{ number_format($d->subtotal,0,',','.') }}</b>
                                        </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    <a href="{{ route('transaksi.cetak', $t->id) }}" class="btn btn-sm btn-success mt-2" target="_blank">
                                        <i class="fas fa-print"></i> Cetak Struk
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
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
        $('#table-transaksi').DataTable();
    });
</script>
@endpush