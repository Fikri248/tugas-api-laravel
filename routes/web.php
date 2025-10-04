<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatFactsController;

Route::get('/', function () {
    return redirect()->route('cat-facts.unique');
});

Route::get('/cat-facts/random', [CatFactsController::class, 'random'])->name('cat-facts.random');
Route::get('/cat-facts/unique', [CatFactsController::class, 'unique'])->name('cat-facts.unique');
Route::get('/cat-facts/meow', [CatFactsController::class, 'meow'])->name('cat-facts.meow');
