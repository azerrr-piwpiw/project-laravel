@extends('layouts.app') 
@section('title', 'Edit Supplier') 
@section('content') 
<div class="main-content"> 
    <section class="section"> 
        <div class="section-header"> 
            <h1>Edit Supplier</h1> 
        </div> 
        <div class="section-body"> 
            <a href="{{ route('supplier.index') }}" class="btn btn-primary mb-3"> 
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Supplier 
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
                    <h4>Form Edit Supplier</h4> 
                </div> 
                <div class="card-body"> 
                    <form action="{{ route('supplier.update', $supplier->id) }}" method="POST"> 
                        @csrf 
                        @method('PUT') 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Nama Supplier</label> 
                            <div class="col-sm-9"> 
                                <input type="text" name="nama_supplier" class="form-control" 
value="{{ old('nama_supplier', $supplier->nama_supplier) }}" required> 
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Alamat</label> 
                            <div class="col-sm-9"> 
                                <textarea name="alamat" class="form-control" rows="3">{{ 
old('alamat', $supplier->alamat) }}</textarea> 
                            </div> 
                        </div>  
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">No Telepon</label> 
                            <div class="col-sm-9"> 
                                <input type="text" name="no_telp" class="form-control" value="{{ 
old('no_telp', $supplier->no_telp) }}"> 
                            </div> 
                        </div> 
                        <div class="form-group row mt-4"> 
                            <div class="col-sm-9 offset-sm-3"> 
                                <button type="submit" class="btn btn-warning"> 
                                    <i class="fas fa-save"></i> Update Supplier 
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