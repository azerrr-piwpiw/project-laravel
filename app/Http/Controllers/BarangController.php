<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\barang;
use App\Models\kategori;
use App\Exports\BarangExport;
use App\Imports\BarangImport;
use Maatwebsite\Excel\Facades\Excel;
class BarangController extends Controller
{
    // public function index()
    // {
    //     $barang = barang::orderBy('nama_barang')->get();
    //     return view('layouts.admin.barang.index', compact('barang'));
    // }

    public function index(Request $request)
    {
        $query = barang::query();
        if($request->has('search')&& $request->search != '')
        {
            $query->where('nama_barang', 'like', "%($request->search)%")
                ->orWhere('kode_barang', 'like', "%($request->search)%")
                ->orWhere('stok', 'like', "%($request->search)%");
        }
        $barang = $query->orderBy('nama_barang')->get();
        return view('layouts.admin.barang.index', compact('barang'))->with('search', $request->search);
    }

    public function edit($id)
    {
        $barang = barang::findOrFail($id);
        return view('layouts.admin.barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $barang = barang::findOrFail($id);

        $request->validate([
            'kode_barang' => 'required|string|max:50|unique:table_barang,kode_barang,' . $barang->id,
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0|gte:harga_beli',
            'satuan' => 'nullable|string|max:50',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $data = $request->except('gambar'); 
        if($request->hasFile('gambar')){
            if($barang->gambar && file_exists(public_path('images/'.$barang->gambar))){
                unlink(public_path('images/'.$barang->gambar));
            }
            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['gambar'] = $filename;
        }
        $barang->update($data);
        return redirect()->route('barang.index')->with('success', 'Barang berhasil di update');
    }

    public function destroy($id)
    {
        $barang = barang::findOrFail($id);
        if($barang->gambar && file_exists(public_path('images/'.$barang->gambar))) {
            unlink(public_path('images/'.$barang->gambar));
        }
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil di hapus.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|string|unique:table_barang,kode_barang|max:50',
            'nama_barang' => 'required|string|max:255',
            'id_kategori' => 'required|exists:table_kategori_barang,id_kategori',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'harga_beli'  => 'required|numeric|min:0',
            'harga_jual'  => 'required|numeric|min:0|gte:harga_beli',
            'satuan' => 'nullable|string|max:50',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->except('gambar'); // ambil semua input kecuali gambar

        // Upload gambar jika ada
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['gambar'] = $filename;
        }

        barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function create()
    {
        $kategori = kategori::orderBy('nama_kategori')->get();
        return view('layouts.admin.barang.create', compact('kategori'));
    }

    public function show()
    {
        return Excel::download(new BarangExport, 'data_barang.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new BarangImport, $request->file('file'));
        return redirect()->back()->with('success', 'Data barang berhasil diimport.');
    }
}
