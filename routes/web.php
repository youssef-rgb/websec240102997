<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MathController;

Route::get('/', [MathController::class, 'welcome'])->name('welcome');
Route::get('/even-numbers', [MathController::class, 'evenNumbers'])->name('even-numbers');
Route::get('/prime-numbers', [MathController::class, 'primeNumbers'])->name('prime-numbers');
Route::get('/multiplication-table', [MathController::class, 'multiplicationTable'])->name('multiplication-table');
