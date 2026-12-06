<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GastoController;
use App\Http\Controllers\DashboardController;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

});

Route::middleware('auth')->group(function () {

    Route::post('gastos/reporte',
        [GastoController::class, 'enviarReporte']
    )->name('gastos.reporte')->middleware('throttle:5,1');

    Route::get('gastos/{gasto}/imagen',
        [GastoController::class, 'imagen']
    )->name('gastos.imagen');

    Route::resource('gastos', GastoController::class)
        ->parameters(['gastos' => 'gasto']);

});

require __DIR__.'/settings.php';
