@extends('layouts.app')

@section('title', 'Data Activity Log')

@push('style')
<!-- CSS Libraries -->
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
@endpush

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Activity Log</h1>
        </div>
<!-- 

        <div class="row mt-2 mb-4">
            <div class="col-12">
                <a href="{{ route('activitylog.create') }}" class="btn btn-primary mr-2 mb-2">
                    <i class="fas fa-plus"></i> Tambah activitylog
                </a>
            </div>
        </div> -->


        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-activitylog">
                        <thead class="text-center">
                            <tr>
                                <th>No</th>
                                <th>Log Name</th> 
                                <th>Description</th>
                                <th>Subject Type</th>
                                <th>Event</th>
                                <th>Subject Id</th>
                                <th>Causer Type</th>
                                <th>Causer Id</th>
                                <th>Properties</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($activitylog as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->log_name }}</td>
                                <td>{{ $item->description }}</td>
                                <td>{{ $item->subject_type }}</td>
                                <td>{{ $item->event }}</td>
                                <td>{{ $item->subject_id }}</td>
                                <td>{{ $item->causer_type }}</td>
                                <td>{{ $item->causer_id }}</td>
                                <td>{{ $item->properties }}</td>
                                <td>
                                    <div class="btn-group align-items-center" style="gap: 5px;">
                                        <form action="{{ route('activitylog.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirmDelete();">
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
        $('#table-activitylog').DataTable();
    });

    function confirmDelete() {
        return confirm("Apakah Anda yakin ingin menghapus activitylog ini?");
    }
</script>
@endpush