<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuplierController;

Route::get('/', function () {
    return view('auth/login');
});

Auth::routes();

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout']);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


//data suplier
Route::get('suplier', [SuplierController::class, 'index'])->name('suplier.index');