@extends('layouts.app') 
@section('title', 'Edit Pegawai') 
@section('content') 
<div class="main-content"> 
    <section class="section"> 
        <div class="section-header"> 
            <h1>Edit Pegawai</h1> 
        </div> 
        <div class="section-body"> 
            <a href="{{ route('pegawai.index') }}" class="btn btn-primary mb-3"> 
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pegawai 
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
                    <h4>Form Edit Pegawai</h4> 
                </div> 
                <div class="card-body"> 
                    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST"> 
                        @csrf 
                        @method('PUT') 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Nama Pegawai</label> 
                            <div class="col-sm-9"> 
                                <input type="text" name="nama_pegawai" class="form-control" 
value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}" required> 
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Alamat</label> 
                            <div class="col-sm-9"> 
                                <textarea name="alamat" class="form-control" rows="3">{{ 
old('alamat', $pegawai->alamat) }}</textarea> 
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">Jenis Kelamin</label> 
                            <div class="col-sm-9"> 
                                <select name="jk" class="form-control">
                                    <option value="L" {{ old('jk', $pegawai->jk) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jk', $pegawai->jk) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div> 
                        </div> 
                        <div class="form-group row"> 
                            <label class="col-sm-3 col-form-label">No Telepon</label> 
                            <div class="col-sm-9"> 
                                <input type="text" name="no_telp" class="form-control" value="{{ 
old('no_telp', $pegawai->no_telp) }}"> 
                            </div> 
                        </div> 
                        <div class="form-group row mt-4"> 
                            <div class="col-sm-9 offset-sm-3"> 
                                <button type="submit" class="btn btn-warning"> 
                                    <i class="fas fa-save"></i> Update Pegawai 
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