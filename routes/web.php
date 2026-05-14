<?php

use Illuminate\Support\Facades\Route;

// Routing tanpa parameter
Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return "Halaman About";
});


// Routing dengan parameter
Route::get('/user/{nama}', function ($nama) {
    return "Nama user: " . $nama;
});

Route::get('/produk/{id}', function ($id) {
    return "ID Produk: " . $id;
});

Route::get('/nilai/{angka}', function ($angka) {
    return "Nilai yang dimasukkan: " . $angka;
});