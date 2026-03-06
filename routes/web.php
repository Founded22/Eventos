<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FestivalController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\LocalEventController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/festivales', [FestivalController::class, 'index'])->name('festivales.index');
Route::get('/giras', [TourController::class, 'index'])->name('giras.index');
Route::get('/locales', [LocalEventController::class, 'index'])->name('locales.index');