<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pelanggan;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = pelanggan::orderBy('nama_pelanggan')->get();
        return view('layouts.admin.pelanggan.index', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255|unique:table_pelanggan,nama_pelanggan',
            'alamat' => 'nullable|string',
            'no_telp' => 'required|string|max:255',
        ]);
        pelanggan::create($request->all());

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function create()
    {
        $pelanggan = pelanggan::orderBy('nama_pelanggan')->get();
        return view('layouts.admin.pelanggan.create', compact('pelanggan'));
    }

    public function edit($id)
    {
        $pelanggan = pelanggan::findOrFail($id);
        return view('layouts.admin.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $pelanggan = pelanggan::findOrFail($id);

        $request->validate([
            'nama_pelanggan' => 'required|string|max:255|unique:table_pelanggan,nama_pelanggan,' . $pelanggan->id,
            'alamat' => 'nullable|string',
            'no_telp' => 'required|string|max:255',
        ]);
        $pelanggan->update($request->all());
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil di update');
    }

    public function destroy($id)
    {
        $pelanggan = pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil di hapus.');
    }
}
