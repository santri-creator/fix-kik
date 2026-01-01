<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Models\Santri;
use App\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. HALAMAN UTAMA & INFORMASI
Route::get('/', function () {
    return view('index'); 
});

Route::get('/artikel-islami', function () { return view('artikel-islami'); });
Route::get('/kabar-kauman', function () { return view('kabar-kauman'); });
Route::get('/berita', function () { return view('berita'); });
Route::get('/berita2', function () { return view('berita2'); });
Route::get('/daftar', function () { return view('daftar'); });
Route::get('/konsultasi', function () { return view('konsultasi'); });
Route::get('/kontak', function () { return view('kontak'); });
Route::get('/masyayikh', function () { return view('masyayikh'); });
Route::get('/profil', function () { return view('profil'); });
Route::get('/psb', function () { return view('psb'); });


// 2. SISTEM LOGIN
Route::get('/login', function () {
    return view('login');
});

// Proses login dikirim ke Controller
Route::post('/proses-login', [LoginController::class, 'prosesLogin']);

// Proses logout
Route::get('/logout', [LoginController::class, 'logout']);


// 3. DASHBOARD (DENGAN PENGIRIMAN DATA)
Route::get('/dashboard', function () {
    // Cek apakah session santri_id ada
    if (!Session::has('santri_id')) {
        return redirect('/login');
    }

    // Ambil data santri dari database berdasarkan ID di session
    $santri = Santri::find(Session::get('santri_id'));

    // Kirim variabel 'data' ke view dashboard.blade.php
    return view('dashboard', ['data' => $santri]);
});