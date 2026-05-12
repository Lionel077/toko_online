<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect('/backend/login');
});

Route::prefix('backend')->group(function () {

    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'proses']);
    Route::get('/logout', [LoginController::class, 'logout']);

    Route::get('/beranda', [BerandaController::class, 'index'])->middleware('auth');

    // ✅ USER (CRUD LENGKAP)
    Route::resource('user', UserController::class)->middleware('auth');

});     