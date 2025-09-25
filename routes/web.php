<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExampleController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ActivitylogController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
});

// Route::middleware(['auth', 'role:kasir'])->group(function () {
//     Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
//     Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
//     Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');

//     Route::get('/transaksi/{id}/cetak',[TransaksiController::class, 'cetakStruk'])->name('transaksi.cetak');
// });

Route::middleware(['auth', 'role:admin,owner'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::resource('barang', BarangController::class);
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    
    Route::resource('kategori', KategoriController::class);
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');

    Route::resource('pelanggan', PelangganController::class);
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');

    Route::resource('supplier', SupplierController::class);
    Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');

    Route::resource('pegawai', PegawaiController::class);
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');

    Route::resource('activitylog', ActivitylogController::class);
    Route::get('/activitylog', [ActivitylogController::class, 'index'])->name('activitylog.index');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');

    Route::get('/transaksi/{id}/cetak',[TransaksiController::class, 'cetakStruk'])->name('transaksi.cetak');

    Route::get('/barang/export',[App\Http\Controllers\BarangController::class, 'exportExcel'])->name('barang.export');
    Route::post('/barang/import',[App\Http\Controllers\BarangController::class, 'import'])->name('barang.import');
});

// Route::middleware(['auth', 'role:kasir'])->group(function () {
    
//     Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
//     Route::resource('activitylog', ActivitylogController::class);
//     Route::get('/activitylog', [ActivitylogController::class, 'index'])->name('activitylog.index');

//     Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
//     Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
//     Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');

//     Route::get('/transaksi/{id}/cetak',[TransaksiController::class, 'cetakStruk'])->name('transaksi.cetak');
// });