<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameAccountController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/game-accounts', [GameAccountController::class, 'index'])->name('game-accounts.index');
