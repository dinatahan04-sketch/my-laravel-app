<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index']);

Route::get('/jalan', [App\Http\Controllers\JalanController::class, 'index']);
Route::get('/jalan/create', [App\Http\Controllers\JalanController::class, 'create']);
Route::post('/jalan', [App\Http\Controllers\JalanController::class, 'store']);
Route::get('/jalan/{id}/edit', [App\Http\Controllers\JalanController::class, 'edit']);
Route::put('/jalan/{id}', [App\Http\Controllers\JalanController::class, 'update']);
Route::delete('/jalan/{id}', [App\Http\Controllers\JalanController::class, 'destroy']);

Route::get('/laporan', [App\Http\Controllers\LaporanController::class, 'index']);
Route::get('/laporan/create', [App\Http\Controllers\LaporanController::class, 'create']);
Route::post('/laporan', [App\Http\Controllers\LaporanController::class, 'store']);
Route::get('/laporan/{id}/edit', [App\Http\Controllers\LaporanController::class, 'edit']);
Route::put('/laporan/{id}', [App\Http\Controllers\LaporanController::class, 'update']);
Route::delete('/laporan/{id}', [App\Http\Controllers\LaporanController::class, 'destroy']);

Route::get('/perbaikan', [App\Http\Controllers\PerbaikanController::class, 'index']);
Route::get('/perbaikan/create', [App\Http\Controllers\PerbaikanController::class, 'create']);
Route::post('/perbaikan', [App\Http\Controllers\PerbaikanController::class, 'store']);
Route::get('/perbaikan/{id}/edit', [App\Http\Controllers\PerbaikanController::class, 'edit']);
Route::put('/perbaikan/{id}', [App\Http\Controllers\PerbaikanController::class, 'update']);
Route::delete('/perbaikan/{id}', [App\Http\Controllers\PerbaikanController::class, 'destroy']);
