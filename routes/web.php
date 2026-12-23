<?php

use Illuminate\Support\Facades\Route;

// Tampilkan halaman sambutan pada alamat utama aplikasi web.
Route::get('/', function () {
    return view('welcome');
});
