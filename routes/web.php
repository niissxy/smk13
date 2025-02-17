<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\PoController;
use App\Http\Controllers\GolonganBarangController;
use App\Http\Controllers\SuplierController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\KelompokBarangController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\SatuanBarangController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\PenerimaanBarangController;
use App\Http\Controllers\PenjualanDetailController;
use App\Http\Controllers\UpdatePasswordController;
use App\Http\Controllers\UserController;
use App\Models\PenerimaanBarang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::get('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('create', [RegisterController::class, 'create']);

$user = Auth::user();

Auth::routes();


Route::get('/', function () {
    return view('auth/login');
});

Auth::routes();


Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout']);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/contoh', [App\Http\Controllers\HomeController::class, 'contoh'])->name('contoh');

//data suplier
Route::get('suplier', [SuplierController::class, 'index'])->name('suplier.index')->middleware('auth');
Route::delete('suplier/{id_suplier}', [SuplierController::class, 'destroy'])->name('suplier.destroy')->middleware('auth');
Route::get('suplier/create', [SuplierController::class, 'create'])->name('suplier.create')->middleware('auth');
Route::post('suplier', [SuplierController::class, 'store'])->name('suplier.store')->middleware('auth');
Route::get('suplier/{id_suplier}/edit', [SuplierController::class, 'edit'])->name('suplier.edit')->middleware('auth');
Route::put('suplier/{id_suplier}', [SuplierController::class, 'update'])->name('suplier.update')->middleware('auth');

//barang
Route::get('barang', [BarangController::class, 'index'])->name('barang.index');
Route::delete('barang/{kode_barang}', [BarangController::class, 'destroy'])->name('barang.destroy');
Route::get('barang/create', [BarangController::class, 'create'])->name('barang.create');
Route::post('barang', [BarangController::class, 'store'])->name('barang.store');
Route::get('barang/{kode_barang}/edit', [BarangController::class, 'edit'])->name('barang.edit');
Route::put('barang/{kode_barang}', [BarangController::class, 'update'])->name('barang.update');

//kelompok barang
Route::get('kelompok', [KelompokBarangController::class, 'index'])->name('kelompok.index')->middleware('auth');
Route::delete('kelompok/{id_kelompok}', [KelompokBarangController::class, 'destroy'])->name('kelompok.destroy')->middleware('auth');
Route::get('kelompok/create', [KelompokBarangController::class, 'create'])->name('kelompok.create')->middleware('auth');
Route::post('kelompok', [KelompokBarangController::class, 'store'])->name('kelompok.store')->middleware('auth');
Route::get('kelompok/{id_kelompok}/edit', [KelompokBarangController::class, 'edit'])->name('kelompok.edit')->middleware('auth');
Route::put('kelompok/{id_kelompok}', [KelompokBarangController::class, 'update'])->name('kelompok.update')->middleware('auth');

//jenis barang
// Route::delete('jenis/{id_jenis}', [JenisController::class, 'destroy'])->name('jenis.destroy')->middleware('auth');
Route::get('jenis', [JenisController::class, 'index'])->name('jenis.index')->middleware('auth');
Route::delete('jenis/{id_jenis}', [JenisController::class, 'destroy'])->name('jenis.destroy')->middleware('auth');
Route::get('jenis/create', [JenisController::class, 'create'])->name('jenis.create')->middleware('auth');
Route::post('jenis', [JenisController::class, 'store'])->name('jenis.store')->middleware('auth');
Route::get('jenis/{id_jenis}/edit', [JenisController::class, 'edit'])->name('jenis.edit')->middleware('auth');
Route::put('jenis/{id_jenis}', [JenisController::class, 'update'])->name('jenis.update')->middleware('auth');

Route::middleware(['level_akses:2'])->group(function () {
    Route::get('user', [UserController::class, 'index'])->name('user.index');
    Route::delete('user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
    Route::get('user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('user', [UserController::class, 'store'])->name('user.store');
    Route::get('user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('user/{id}', [UserController::class, 'update'])->name('user.update');
    Route::get('user/{id}/detail', [UserController::class, 'detail'])->name('user.detail');
});

Route::get('satuan', [SatuanController::class, 'index'])->name('satuan.index')->middleware('auth');
Route::delete('satuan/{id}', [SatuanController::class, 'destroy'])->name('satuan.destroy');
Route::get('satuan/create', [SatuanController::class, 'create'])->name('satuan.create')->middleware('auth');
Route::post('satuan', [SatuanController::class, 'store'])->name('satuan.store')->middleware('auth');
Route::get('satuan/{id}/edit', [SatuanController::class, 'edit'])->name('satuan.edit')->middleware('auth');
Route::put('satuan/{id}', [SatuanController::class, 'update'])->name('satuan.update')->middleware('auth');


Route::get('password/edit', [UpdatePasswordController::class, 'edit'])->name('password.edit')->middleware('auth');
Route::put('password/edit', [UpdatePasswordController::class, 'update'])->middleware('auth');

//golongan barang
Route::get('golongan', [GolonganBarangController::class, 'index'])->name('golongan.index')->middleware('auth');
Route::delete('golongan/{id_golongan}', [GolonganBarangController::class, 'destroy'])->name('golongan.destroy')->middleware('auth');
Route::get('golongan/create', [GolonganBarangController::class, 'create'])->name('golongan.create')->middleware('auth');
Route::post('golongdataGudang an', [GolonganBarangController::class, 'store'])->name('golongan.store')->middleware('auth');
Route::get('golongan/{id_golongan}/edit', [GolonganBarangController::class, 'edit'])->name('golongan.edit')->middleware('auth');
Route::put('golongan/{id_golongan}', [GolonganBarangController::class, 'update'])->name('golongan.update')->middleware('auth');

//customers
Route::get('customer', [CustomersController::class, 'index'])->name('customer.index')->middleware('auth');
Route::delete('customer/{customer_id}', [CustomersController::class, 'destroy'])->name('customer.destroy')->middleware('auth');
Route::get('customer/create', [CustomersController::class, 'create'])->name('customer.create')->middleware('auth');
Route::post('customer', [CustomersController::class, 'store'])->name('customer.store')->middleware('auth');
Route::get('customer/{customer_id}/edit', [CustomersController::class, 'edit'])->name('customer.edit')->middleware('auth');
Route::put('customer/{customer_id}', [CustomersController::class, 'update'])->name('customer.update')->middleware('auth');

//Purchase Order
Route::get('po', [PoController::class, 'index'])->name('po.index')->middleware('auth');
Route::delete('po/{kode_po}', [PoController::class, 'destroy'])->name('po.destroy')->middleware('auth');
Route::get('po/create', [PoController::class, 'create'])->name('po.create')->middleware('auth');
Route::post('po', [PoController::class, 'store'])->name('po.store')->middleware('auth');
Route::get('po/{kode_po}/edit', [PoController::class, 'edit'])->name('po.edit')->middleware('auth');
Route::put('po/{kode_po}', [PoController::class, 'update'])->name('po.update')->middleware('auth');
Route::get('po/{kode_po}', [PoController::class, 'show'])->name('po.show')->middleware('auth');
Route::post('/get-supplier-items/{supplier}', [PoController::class, 'getSupplierItems'])
    ->name('po.get-supplier-items')
    ->middleware('auth');

//gudang
Route::get('gudang', [GudangController::class, 'index'])->name('gudang.index');
Route::get('/check-barang', function (Request $request) {
    $namaBarang = $request->input('nama_barang');
    $exists = DB::table('xtb_barang')->where('nama_barang', $namaBarang)->exists();
    return response()->json(['exists' => $exists]);
});

//penerimaan barang
Route::get('/penerimaan', [PenerimaanBarangController::class, 'index'])->name('penerimaan.index')->middleware('auth');
Route::delete('/penerimaan/{kode_penerimaan}', [PenerimaanBarangController::class, 'destroy'])->name('penerimaan.destroy')->middleware('auth');
Route::get('/penerimaan/create', [PenerimaanBarangController::class, 'create'])->name('penerimaan.create')->middleware('auth');
Route::post('/penerimaan', [PenerimaanBarangController::class, 'store'])->name('penerimaan.store')->middleware('auth');
Route::get('/penerimaan/{kode_penerimaan}/edit', [PenerimaanBarangController::class, 'edit'])->name('penerimaan.edit')->middleware('auth');
Route::put('/penerimaan/{kode_penerimaan}', [PenerimaanBarangController::class, 'update'])->name('penerimaan.update')->middleware('auth');
Route::get('/penerimaan/{kode_penerimaan}', [PenerimaanBarangController::class, 'show'])->name('penerimaan.show');

//penjualanapp/Http/Controllers/PenjualanController.php
Route::get('penjualan', [PenjualanController::class, 'index'])->name('penjualan.index')->middleware('auth');
Route::delete('penjualan/{kode}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy')->middleware('auth');
Route::get('penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create')->middleware('auth');
Route::post('penjualan', [PenjualanController::class, 'store'])->name('penjualan.store')->middleware('auth');
Route::get('penjualan/{kode}/edit', [PenjualanController::class, 'edit'])->name('penjualan.edit')->middleware('auth');
Route::put('penjualan/{kode}', [PenjualanController::class, 'update'])->name('penjualan.update')->middleware('auth');
Route::get('penjualan/{kode}', [PenjualanController::class, 'show'])->name('penjualan.show');


Route::get('distribusi', [DistribusiController::class, 'index'])->name('distribusi.index');
Route::delete('distribusi/{kode}', [DistribusiController::class, 'destroy'])->name('distribusi.destroy');
Route::get('distribusi/create', [DistribusiController::class, 'create'])->name('distribusi.create');
Route::post('distribusi', [DistribusiController::class, 'store'])->name('distribusi.store');
Route::get('get-stok/{kode_barang}', [DistribusiController::class, 'getStok'])->name('distribusi.getStok');
Route::put('distribusi/{kode}', [DistribusiController::class, 'update'])->name('distribusi.update');
Route::get('distribusi/{kode}/edit', [DistribusiController::class, 'edit'])->name('distribusi.edit');
Route::get('distribusi/{kode}', [DistribusiController::class, 'show'])->name('distribusi.show');
Route::post('/get-barang-by-gudang', [DistribusiController::class, 'getBarangByGudang']);
