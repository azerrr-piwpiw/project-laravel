<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pelanggan extends Model
{
    protected $table = 'table_pelanggan';
    protected $fillable = [
        'nama_pelanggan',
        'alamat',
        'no_telp',
    ];
}
