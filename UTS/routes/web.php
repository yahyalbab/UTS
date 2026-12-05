<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BiodataController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/biodata');
});

// autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// biodata (wajib login)
Route::middleware('auth')->group(function () {
    Route::get('/biodata', [BiodataController::class, 'index'])->name('biodata.index');
    Route::get('/biodata/create', [BiodataController::class, 'create'])->name('biodata.create');
    Route::post('/biodata', [BiodataController::class, 'store'])->name('biodata.store');
    Route::get('/biodata/{biodata}/edit', [BiodataController::class, 'edit'])->name('biodata.edit');
    Route::put('/biodata/{biodata}', [BiodataController::class, 'update'])->name('biodata.update');
    Route::delete('/biodata/{biodata}', [BiodataController::class, 'destroy'])->name('biodata.destroy');
});