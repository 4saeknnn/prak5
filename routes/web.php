<?php

use Illuminate\Support\Facades\Route;

// ROUTE TANPA PARAMETER

Route::get('/', function () {
    return "Ini halaman Home";
});

Route::get('/about', function () {
    return "Ini halaman About";
});

// ROUTE DENGAN PARAMETER

Route::get('/user/{nama}', function ($nama) {
    return "Halo, $nama";
});

Route::get('/produk/{id}', function ($id) {
    return "Produk dengan ID: $id";
});

Route::get('/kategori/{namaKategori}', function ($namaKategori) {
    return "Kategori: $namaKategori";
});