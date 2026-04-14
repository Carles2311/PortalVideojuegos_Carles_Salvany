<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GameController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\PlayController;

Route::get('/jugar/{id}', [GameController::class, 'play'])->name('games.play');

Route::get('/games/create', [GameController::class, 'create'])->name('games.create');
Route::get('/games/edit/index', [GameController::class, 'showGames'])->name('games.edit.index');
Route::post('/games', [GameController::class, 'store'])->name('games.store');
Route::get('/games/{id}/edit', [GameController::class, 'edit'])->name('games.edit');
Route::put('/games/{id}/update', [GameController::class, 'update'])->name('games.update');
Route::delete('/games/{id}/destroy', [GameController::class, 'destroy'])->name('games.destroy');

require __DIR__.'/auth.php';
