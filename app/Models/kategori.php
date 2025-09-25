<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kategori extends Model
{
    protected $table = 'table_kategori_barang';
    protected $primaryKey = 'id_kategori';
    protected $fillable = [
        'nama_kategori',
        'keterangan',
    ];

    public function barang()
    {
        return $this->hasMany(barang::class,'id_kategori');
    }
}
