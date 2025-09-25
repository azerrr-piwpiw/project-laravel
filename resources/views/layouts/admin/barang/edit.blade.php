@extends('layouts.app') 
@section('title', 'Edit Barang') 
@section('content') 
<div class="main-content"> 
    <section class="section"> 
        <div class="section-header"> 
            <h1>Edit Barang</h1> 
        </div> 
        <div class="section-body"> 
            <a href="{{ route('barang.index') }}" class="btn btn-primary mb-3"> 
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Barang 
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
                    <h4>Form Edit Barang</h4> 
                </div> 
                <div class="card-body"> 
                    <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data"> 
                        @csrf 
                        @method('PUT') 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Kode Barang</label> 
                            <div class="col-sm-9"> 
                                <input type="text" name="kode_barang" class="form-control" 
value="{{ old('kode_barang', $barang->kode_barang) }}" required> 
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Nama Barang</label> 
                            <div class="col-sm-9"> 
                                <input type="text" name="nama_barang" class="form-control" 
value="{{ old('nama_barang', $barang->nama_barang) }}" required> 
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Deskripsi</label> 
                            <div class="col-sm-9"> 
                                <textarea name="deskripsi" class="form-control" rows="3">{{ 
old('deskripsi', $barang->deskripsi) }}</textarea> 
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Stok</label> 
                            <div class="col-sm-9"> 
                                <input type="number" name="stok" class="form-control" value="{{ 
old('stok', $barang->stok) }}" min="0" required> 
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Harga Beli</label> 
                            <div class="col-sm-9"> 
                                <input type="number" name="harga_beli" class="form-control" 
value="{{ old('harga_beli', $barang->harga_beli) }}" step="0.01" required> 
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Harga Jual</label> 
                            <div class="col-sm-9"> 
                                <input type="number" name="harga_jual" class="form-control" 
value="{{ old('harga_jual', $barang->harga_jual) }}" step="0.01" required> 
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Satuan</label> 
                            <div class="col-sm-9"> 
                                <input type="text" name="satuan" class="form-control" value="{{ 
old('satuan', $barang->satuan) }}"> 
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Gambar Barang</label> 
                            <div class="col-sm-9"> 
                                @if($barang->gambar) 
                                <img src="{{ asset('images/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}" class="img-thumbnail" style="max-height: 150px;"> 
                                @endif 
                            </div>
                            <input type="file" name="gambar" class="form-control"> 
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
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