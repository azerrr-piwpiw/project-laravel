<?php 
 
namespace App\Models; 
 
use Illuminate\Database\Eloquent\Model; 
use Spatie\Activitylog\Traits\LogsActivity; 
use Spatie\Activitylog\LogOptions; 
 
class barang extends Model 
{ 
    use LogsActivity; 
 
    protected $table = 'table_barang'; 
 
    protected $fillable = [ 
        'kode_barang', 
        'nama_barang',
        'gambar',
        'deskripsi', 
        'stok', 
        'harga_beli', 
        'harga_jual', 
        'satuan', 
        'id_kategori', 
    ]; 
 
    public function kategori() 
    { 
        return $this->belongsTo(kategori::class, 'id_kategori'); 
    } 
 
//Bagian LogActivity 
    public function getActivitylogOptions(): LogOptions 
    { 
        return LogOptions::defaults() 
            ->useLogName('barang') //NamaLog 
            ->logOnly([ 
                'kode_barang', 
                'nama_barang', 
                'deskripsi', 
                'stok', 
                'harga_beli', 
                'harga_jual', 
                'satuan', 
                'id_kategori' 
            ]) 
            ->logOnlyDirty() // hanya log kalau ada perubahan 
            ->dontSubmitEmptyLogs(); // jangan simpan log kosong 
    } 
}
// <?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class barang extends Model
// {
//     protected $table = 'table_barang';
//     protected $fillable = [
//         'kode_barang',
//         'nama_barang',
//         'id_kategori',
//         'deskripsi',
//         'stok',
//         'harga_beli',
//         'harga_jual',
//         'satuan',
//     ];

//     public function kategori()
//     {
//         return $this->belongsTo(kategori::class,'id_kategori');
//     }
// }
