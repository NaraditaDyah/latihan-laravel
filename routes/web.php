<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HalloController;
use App\Http\Controllers\cobablade;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/todo', function () {
    return 'Halaman Todo App';
});

Route::get('/halo', function () {
    return "halo ";
});

Route::get("/halo1", function () {
    return view("halo1");
});

Route::get('/halo2', [HalloController::class, 'index']);

Route::get('/halo3', [cobablade::class, 'index']);