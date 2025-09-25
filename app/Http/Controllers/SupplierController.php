<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\supplier;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = supplier::orderBy('nama_supplier')->get();
        return view('layouts.admin.supplier.index', compact('supplier'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255|unique:table_supplier,nama_supplier',
            'alamat' => 'nullable|string',
            'no_telp' => 'required|string|max:255',
        ]);
        supplier::create($request->all());

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function create()
    {
        $supplier = supplier::orderBy('nama_supplier')->get();
        return view('layouts.admin.supplier.create', compact('supplier'));
    }

    public function edit($id)
    {
        $supplier = supplier::findOrFail($id);
        return view('layouts.admin.supplier.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $supplier = supplier::findOrFail($id);

        $request->validate([
            'nama_supplier' => 'required|string|max:255|unique:table_supplier,nama_supplier,' . $supplier->id,
            'alamat' => 'nullable|string',
            'no_telp' => 'required|string|max:255',
        ]);
        $supplier->update($request->all());
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil di update');
    }

    public function destroy($id)
    {
        $supplier = supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil di hapus.');
    }
}
