@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Tambah Barang</h1>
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
                    <h4>Form Tambah Barang</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Kode Barang</label>
                            <div class="col-sm-9">
                                <input type="text" name="kode_barang" class="form-control" value="{{ old('kode_barang') }}" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Nama Barang</label>
                            <div class="col-sm-9">
                                <input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang') }}" required>
                            </div>
                        </div>
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label" for="id_kategori">Kategori Barang</label> 
                            <div class="col-sm-9">
                                <select name="id_kategori" class="form-control" required> 
                                    <option value="">-- Pilih Kategori --</option> 
                                    @foreach ($kategori as $kat) 
                                    <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option> 
                                    @endforeach 
                                </select> 
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Deskripsi</label>
                            <div class="col-sm-9">
                                <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi') }}</textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Stok</label>
                            <div class="col-sm-9">
                                <input type="number" name="stok" class="form-control" value="{{ old('stok') }}" min="0" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Harga Beli</label>
                            <div class="col-sm-9">
                                <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli') }}" step="0.01" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Harga Jual</label>
                            <div class="col-sm-9">
                                <input type="number" name="harga_jual" class="form-control" value="{{ old('harga_jual') }}" step="0.01" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Satuan</label>
                            <div class="col-sm-9">
                                <input type="text" name="satuan" class="form-control" value="{{ old('satuan') }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Gambar Barang</label>
                            <div class="col-sm-9">
                                <input type="file" name="gambar" class="form-control">
                            </div>
                        </div>
                        <div class="form-group row mt-4">
                            <div class="col-sm-9 offset-sm-3">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-plus"></i> Simpan Barang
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
