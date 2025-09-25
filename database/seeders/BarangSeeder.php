<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('barang')->insert([
            [
            'kode_barang' => 'BR001',
            'nama_barang' => 'Obeng',
            'deskripsi' => 'Obeng Biasa',
            'stok' => 50,
            'harga_beli' => 15000,
            'harga_jual' => 20000,
            'keterangan' => 'pcs',
            'created_at' => now(),
            'updated_at'  => now(),
            ]
        ]);
    }
}
