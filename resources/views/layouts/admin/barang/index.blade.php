@extends('layouts.app')

@section('title', 'Data Barang')

@push('style')
<!-- CSS Libraries -->
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
@endpush

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Barang</h1>
        </div>


        <div class="row mt-2 mb-4">
            <div class="col-12">
                <a href="{{ route('barang.create') }}" class="btn btn-primary mr-2 mb-2">
                    <i class="fas fa-plus"></i> Tambah Barang
                </a>
                <a href="{{ route('barang.export') }}" class="btn btn-danger mr-2 mb-2">
                    <i class="fas fa-file-excel"></i> Export Excel 
                </a>
                <form action="{{ route('barang.import') }}" method="POST" enctype="multipart/form-data" class="d-inline">
                    @csrf
                    <div class="mb-3">
                        <label for="file" class="form-label">Import Barang (Excel/CSV)</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success">Import</button>
                </form>
            </div>
        </div>


        <div class="card shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <form action="{{ route('barang.index') }}" method="POST" class="d-flex" style="gap:10px;">
                        <input type="text" name="search" class="form-control" placeholder="Cari barang (Nama/Kode)" value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Reset</a>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped" id="table-barang">
                        <thead class="text-center">
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th> 
                                <th>Nama Barang</th> 
                                <th>Gambar</th> 
                                <th>Kategori</th> 
                                <th>Deskripsi</th> 
                                <th>Stok</th> 
                                <th>Harga Beli</th> 
                                <th>Harga Jual</th> 
                                <th>Satuan</th> 
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($barang as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->kode_barang }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>
                                    @if ($item->gambar)
                                        <img src="{{ asset('images/' . $item->gambar) }}" 
                                            alt="{{ $item->nama_barang }}" 
                                            width="100">
                                    @else
                                        <span class="text-muted">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td>{{ $item->kategori->nama_kategori }}</td>
                                <td>{{ $item->deskripsi }}</td>
                                <td>{{ $item->stok }}</td>
                                <td>{{ $item->harga_beli }}</td>
                                <td>{{ $item->harga_jual }}</td>
                                <td>{{ $item->satuan }}</td>
                                <td>
                                    <div class="btn-group align-items-center" style="gap: 5px;">
                                        <a href="{{ route('barang.edit',$item->id) }}" class="btn btn-success btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('barang.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirmDelete();">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                            <!-- @if(session('success'))
                                                <div class="alert alert-success">
                                                    {{ session('success')}}
                                                </div>
                                            @endif -->
                                        </form>
                                        <a href="" class="btn btn-primary btn-sm" title="Detail">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                    </div>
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
    $(document).ready(function () {
        $('#table-barang').DataTable();
    });

    function confirmDelete() {
        return confirm("Apakah Anda yakin ingin menghapus barang ini?");
    }
</script>
@endpush