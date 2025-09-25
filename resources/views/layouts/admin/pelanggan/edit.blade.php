@extends('layouts.app') 
@section('title', 'Edit Pelanggan') 
@section('content') 
<div class="main-content"> 
    <section class="section"> 
        <div class="section-header"> 
            <h1>Edit Pelanggan</h1> 
        </div> 
        <div class="section-body"> 
            <a href="{{ route('pelanggan.index') }}" class="btn btn-primary mb-3"> 
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pelanggan 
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
                    <h4>Form Edit Pelanggan</h4> 
                </div> 
                <div class="card-body"> 
                    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST"> 
                        @csrf 
                        @method('PUT') 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Nama Pelanggan</label> 
                            <div class="col-sm-9"> 
                                <input type="text" name="nama_pelanggan" class="form-control" 
value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" required> 
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Alamat</label> 
                            <div class="col-sm-9"> 
                                <textarea name="alamat" class="form-control" rows="3">{{ 
old('alamat', $pelanggan->alamat) }}</textarea> 
                            </div> 
                        </div>  
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">No Telphon</label> 
                            <div class="col-sm-9"> 
                                <input type="text" name="no_telp" class="form-control" value="{{ 
old('no_telp', $pelanggan->no_telp) }}"> 
                            </div> 
                        </div> 
                        <div class="form-group row mt-4"> 
                            <div class="col-sm-9 offset-sm-3"> 
                                <button type="submit" class="btn btn-warning"> 
                                    <i class="fas fa-save"></i> Update Pelanggan 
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