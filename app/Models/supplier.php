<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class supplier extends Model
{
    protected $table = 'table_supplier';
    protected $fillable = [
        'nama_supplier',
        'alamat',
        'no_telp',
    ];
}
