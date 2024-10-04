<?php

use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
use App\Http\Controllers\SuplierController;
=======
use App\Http\Controllers\JenisController;
>>>>>>> 2257a6e61744d42d4912e33eed353099b9b61035

Route::get('/', function () {
    return view('auth/login');
});

Auth::routes();

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout']);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

<<<<<<< HEAD

//data suplier
Route::get('suplier', [SuplierController::class, 'index'])->name('suplier.index');
=======
//jenis barang
Route::get('jenis', [JenisController::class, 'index'])->name('jenis.index')->middleware('auth');
Route::delete('jenis/{id_jenis}', [JenisController::class])->middleware('auth');
Route::get('jenis/create', [JenisController::class, 'create'])->name('jenis.create')->middleware('auth');
Route::post('jenis', [JenisController::class, 'store'])->name('jenis.store')->middleware('auth');
Route::get('jenis/{id_jenis}/edit', [JenisController::class, 'edit'])->name('jenis.edit')->middleware('auth');
Route::put('jenis/{id_jenis}', [JenisController::class, 'update'])->name('jenis.update')->middleware('auth');
Route::get('jenis/show', [JenisController::class, 'show'])->name('jenis.show')->middleware('auth');
>>>>>>> 2257a6e61744d42d4912e33eed353099b9b61035
