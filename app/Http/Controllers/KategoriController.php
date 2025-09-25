<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\kategori;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = kategori::orderBy('nama_kategori')->get();
        return view('layouts.admin.kategori.index', compact('kategori'));
    }

    public function edit($id)
    {
        $kategori = kategori::findOrFail($id);
        return view('layouts.admin.kategori.edit',compact('kategori'));
    }

    public function update(Request $request,$id)
    {
        $kategori = kategori::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:table_kategori_barang,nama_kategori,'.$kategori->id_kategori . ',id_kategori',
            'keterangan' => 'nullable|string',
        ]);
        $kategori->update($request-> all());
        return redirect()->route('kategori.index')->with('success','Kategori berhasil di update');
    }

    public function destroy($id){
        $kategori = kategori::findOrFail($id);
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil di hapus.');
    }

    public function create()
    {
        return view('layouts.admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|unique:table_kategori_barang,nama_kategori|max:255',
            'keterangan' => 'nullable|string',
        ]);
        kategori::create($request->all());

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }
}
