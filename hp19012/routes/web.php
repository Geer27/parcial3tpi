<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CreditoController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\ClienteController;

Route::get('/', function () {
    return view('home');
});

Route::get('/credito', [CreditoController::class, 'index'])->name('credito.index');
Route::post('/credito/calcular', [CreditoController::class, 'calcular'])->name('credito.calcular');

Route::resource('departamentos', DepartamentoController::class);
Route::resource('clientes', ClienteController::class);
