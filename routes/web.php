<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return "Hello, nama";
});

Route::get('/user/{name}', function ($name) {
    return "Nama Saya $name";
});

Route::get('/greet/{name?}', function ($name = 'Guest') {
    return "Halo, $name";
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/about', function () {
    return view('about', ['name' => 'Nama anda']);
});

Route::get('/home', function () {
    return 'Halo, Ini adalah halaman Home';
})->name('home.page');

Route::get('/form', [DataController::class, 'form']);
Route::post('/proses', [DataController::class, 'proses']);

Route::get('/RegistrasiKost', [DataController::class, 'RegistrasiKost']);
Route::post('/prosesRegistrasi', [DataController::class, 'prosesRegistrasi']);

Route::get('/LoginUMKM', function () {
    return view('LoginUMKM');
})->name('LoginUMKM');;

Route::get('/RegistrasiUMKM', function () {
    return view('RegistrasiUMKM');
})->name('RegistrasiUMKM');;

Route::get('/HomePageUMKM', function () {
    return view('HomePageUMKM');
});

Route::get('/PembayaranUMKM', function () {
    return view('PembayaranUMKM');
})->name('PembayaranUMKM');;;

Route::get('/DataPenjualUMKM', function () {
    return view('DataPenjualUMKM');
})->name('DataPenjualUMKM');;;

Route::get('/PemesananUMKM', function () {
    return view('PemesananUMKM');
})->name('PemesananUMKM');;;


