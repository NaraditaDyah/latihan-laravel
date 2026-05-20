<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LanmakController;


Route::get('/', [LanmakController::class, 'index']);
Route::get('/api/get-sales', [LanmakController::class, 'getSales']);
Route::post('/api/kirim-pesan', [LanmakController::class, 'storeMessage']);

Route::get('/home', [LanmakController::class, 'index']);
Route::get('/about', [LanmakController::class, 'about']);