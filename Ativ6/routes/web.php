<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;

Route::get('/', function () {
    return redirect()->route('cards.index');
});

Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
Route::get('/cards/create', [CardController::class, 'create'])->name('cards.create');
Route::post('/cards', [CardController::class, 'store'])->name('cards.store');
