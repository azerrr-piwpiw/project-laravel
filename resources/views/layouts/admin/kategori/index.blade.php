@extends('layouts.app')

@section('title', 'Data Kategori')

@push('style')
<!-- CSS Libraries -->
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
@endpush

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Kategori</h1>
        </div>


        <div class="row mt-2 mb-4">
            <div class="col-12">
                <a href="{{ route('kategori.create') }}" class="btn btn-primary mr-2 mb-2">
                    <i class="fas fa-plus"></i> Tambah Kategori
                </a>
            </div>
        </div>


        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-barang">
                        <thead class="text-center">
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th> 
                                <th>Keterangan</th> 
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($kategori as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nama_kategori }}</td>
                                <td>{{ $item->keterangan }}</td>
                                <td>
                                    <div class="btn-group align-items-center" style="gap: 5px;">
                                        <a href="{{ route('kategori.edit',$item->id_kategori) }}" class="btn btn-success btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('kategori.destroy', $item->id_kategori) }}" method="POST" style="display: inline;" onsubmit="return confirmDelete();">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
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
        $('#table-kategori').DataTable();
    });

    function confirmDelete() {
        return confirm("Apakah Anda yakin ingin menghapus barang ini?");
    }
</script>
@endpush