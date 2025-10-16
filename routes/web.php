<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cartas', [CartaController::class, 'index'])->name('cartas.index');
Route::get('/cartas/create', [CartaController::class, 'create'])->name('cartas.create');
Route::post('/cartas', [CartaController::class, 'store'])->name('cartas.store');
Route::delete('/cartas/{id}', [CartaController::class, 'destroy'])->name('cartas.destroy');
Route::get('/cartas/test-create', [CartaController::class, 'testCreate']);
