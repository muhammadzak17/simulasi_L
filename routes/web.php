<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EskulController;
use App\Http\Controllers\GaleriController;

Route::get('/', function () {
    return view('index');
});
Route::get('/home', function () {
    return view('index');
});
Route::get('/profil', function () {
    return view('profil');
});

Route::get('/visi-misi', function () {
    return view('visimisi');
});
Route::get('/eskul', [EskulController::class, 'index']);
Route::get('/galeri', [GaleriController::class, 'index']);