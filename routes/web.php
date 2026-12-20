<?php

use App\Http\Controllers\CalculatorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CalculatorController::class, 'index'])->name('dashboard');
Route::get('/kalkulator', [CalculatorController::class, 'calculator'])->name('calculator');
Route::post('/kalkulator', [CalculatorController::class, 'calculate'])->name('calculator.calculate');
Route::get('/riwayat', [CalculatorController::class, 'history'])->name('history');
Route::delete('/riwayat/{calculationHistory}', [CalculatorController::class, 'destroy'])->name('history.destroy');
