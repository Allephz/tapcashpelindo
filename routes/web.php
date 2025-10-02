<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TapcashController;

Route::get('/', [TapcashController::class, 'dashboard']);
Route::get('/dashboard', [TapcashController::class, 'dashboard']);
Route::get('/master-tipe', [TapcashController::class, 'masterTipe']);
Route::post('/master-tipe', [TapcashController::class, 'storeTipe']);
Route::delete('/master-tipe/{id}', [TapcashController::class, 'destroyTipe']);
Route::get('/tambah-tapcash', [TapcashController::class, 'tambahTapcash']);
Route::post('/tambah-tapcash', [TapcashController::class, 'storeTapcash']);
Route::get('/dashboard/{id}/edit', [TapcashController::class, 'editTapcash']);
Route::put('/dashboard/{id}', [TapcashController::class, 'updateTapcash']);
Route::delete('/dashboard/{id}', [TapcashController::class, 'destroyTapcash']);
