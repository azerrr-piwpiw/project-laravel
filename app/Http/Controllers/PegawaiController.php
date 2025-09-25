<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pegawai;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = pegawai::orderBy('nama_pegawai')->get();
        return view('layouts.admin.pegawai.index', compact('pegawai'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required|string|max:255|unique:table_pegawai,nama_pegawai',
            'alamat' => 'nullable|string',
            'jk' => 'required|string|max:10',
            'no_telp' => 'required|string|max:255',
        ]);
        pegawai::create($request->all());

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function create()
    {
        $pegawai = pegawai::orderBy('nama_pegawai')->get();
        return view('layouts.admin.pegawai.create', compact('pegawai'));
    }

    public function edit($id)
    {
        $pegawai = pegawai::findOrFail($id);
        return view('layouts.admin.pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, $id)
    {
        $pegawai = pegawai::findOrFail($id);

        $request->validate([
            'nama_pegawai' => 'required|string|max:255|unique:table_pegawai,nama_pegawai,' . $pegawai->id,
            'alamat' => 'nullable|string',
            'jk' => 'required|string|max:10',
            'no_telp' => 'required|string|max:255',
        ]);
        $pegawai->update($request->all());
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil di update');
    }

    public function destroy($id)
    {
        $pegawai = pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil di hapus.');
    }
}
