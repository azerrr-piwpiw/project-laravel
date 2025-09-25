<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pegawai extends Model
{
    protected $table = 'table_pegawai';
    protected $fillable = [
        'nama_pegawai',
        'alamat',
        'jk',
        'no_telp',
    ];
}
