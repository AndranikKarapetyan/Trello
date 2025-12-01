<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\BoardListController;
use App\Http\Controllers\CardController;

Route::get('/', function () {
    return redirect()->route('boards.index');
});

Route::resource('boards', BoardController::class);

Route::post('/boards/{board}/lists', [BoardListController::class, 'store'])->name('lists.store');
Route::put('/lists/{list}', [BoardListController::class, 'update'])->name('lists.update');
Route::delete('/lists/{list}', [BoardListController::class, 'destroy'])->name('lists.destroy');
Route::post('/lists/position', [BoardListController::class, 'updatePosition'])->name('lists.position');

Route::post('/lists/{list}/cards', [CardController::class, 'store'])->name('cards.store');
Route::put('/cards/{card}', [CardController::class, 'update'])->name('cards.update');
Route::delete('/cards/{card}', [CardController::class, 'destroy'])->name('cards.destroy');
Route::post('/cards/move', [CardController::class, 'move'])->name('cards.move');
