<?php

namespace App\Imports;

use App\Models\barang;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BarangImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new barang([
            'kode_barang' => $row['kode_barang'] ?? null,
            'nama_barang' => $row['nama_barang'] ?? null,
            'deskripsi' => $row['deskripsi'] ?? null,
            'stok' => $row['stok'] ?? 0,
            'harga_beli' => $row['harga_beli'] ?? 0,
            'harga_jual' => $row['harga_jual'] ?? 0,
            'satuan' => $row['satuan'] ?? null,
            'id_kategori' => $row['id_kategori'] ?? null,
            'gambar' => null,
        ]);
    }
}
