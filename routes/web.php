<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome'); // Halaman utama (Home)
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/layanan', function () {
    return view('layanan');
});

Route::get('/artikel', function () {
    return view('artikel');
});

Route::get('/hubungi', function () {
    return view('hubungi');
});