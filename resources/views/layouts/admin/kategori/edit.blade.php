@extends('layouts.app') 
@section('title', 'Edit kategori') 
@section('content') 
<div class="main-content"> 
    <section class="section"> 
        <div class="section-header"> 
            <h1>Edit kategori</h1> 
        </div> 
        <div class="section-body"> 
            <a href="{{ route('kategori.index') }}" class="btn btn-primary mb-3"> 
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar kategori 
            </a> 
            @if (session('success')) 
                <div class="alert alert-success">{{ session('success') }}</div> 
            @endif 
            @if ($errors->any()) 
                <div class="alert alert-danger"> 
                    <ul class="mb-0"> 
                        @foreach ($errors->all() as $err) 
                            <li>{{ $err }}</li> 
                        @endforeach 
                    </ul> 
                </div> 
            @endif 
            <div class="card"> 
                <div class="card-header"> 
                    <h4>Form Edit kategori</h4> 
                </div> 
                <div class="card-body"> 
                    <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST"> 
                        @csrf 
                        @method('PUT') 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Nama Kategori</label> 
                            <div class="col-sm-9"> 
                                <input type="text" name="nama_kategori" class="form-control" 
value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required> 
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Keterangan</label> 
                            <div class="col-sm-9"> 
                                <input type="text" name="keterangan" class="form-control" 
value="{{ old('keterangan', $kategori->keterangan) }}" required> 
                            </div> 
                        </div>
                        <div class="form-group row mt-4"> 
                            <div class="col-sm-9 offset-sm-3"> 
                                <button type="submit" class="btn btn-warning"> 
                                    <i class="fas fa-save"></i> Update Barang 
                                </button> 
                            </div> 
                        </div>  
                    </form> 
                </div> 
            </div> 
        </div> 
    </section> 
</div> 
@endsection 