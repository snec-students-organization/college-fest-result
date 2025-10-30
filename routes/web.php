<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FestResultController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/results', [FestResultController::class, 'index'])->name('results.index');
Route::get('/results/create', [FestResultController::class, 'create'])->name('results.create');
Route::post('/results', [FestResultController::class, 'store'])->name('results.store');
Route::get('/results/{festResult}/edit', [FestResultController::class, 'edit'])->name('results.edit');
Route::put('/results/{festResult}', [FestResultController::class, 'update'])->name('results.update');
Route::delete('/results/{festResult}', [FestResultController::class, 'destroy'])->name('results.destroy');
