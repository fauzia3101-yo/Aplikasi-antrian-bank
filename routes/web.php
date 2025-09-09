<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DtPegawaiController;

// Halaman login (GET)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// Proses login (POST)
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Logout (POST)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard utama
Route::get('/dashboard', function () {
    return view('dashboard'); 
})->middleware('auth')->name('dashboard');

// Locked antrian
Route::get('/locked', function () {
    return view('locked');
})->name('locked');

Route::get('/panggilanAntrian', function () {
    return view('panggilanAntrian');
})->name('Panggilan Antrian');