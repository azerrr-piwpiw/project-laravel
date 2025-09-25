<?php

namespace App\Exports;

use App\Models\barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
class BarangExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return barang::select(
            'kode_barang', 
            'nama_barang',
            'gambar',
            'deskripsi', 
            'stok', 
            'harga_beli', 
            'harga_jual', 
            'satuan',
            'id_kategori'
        )->get();
    }
    
    public function headings(): array
    {
        return [
            'Kode Barang', 
            'Nama Barang',
            'Gambar',
            'Deskripsi', 
            'Stok', 
            'Harga Beli', 
            'Harga Jual', 
            'Satuan',
            'ID Kategori' 
        ];
    }
}
