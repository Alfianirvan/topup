<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\TopUpController;
use App\Http\Controllers\MiniGameController;
use App\Http\Controllers\TransactionController;

Route::get('/', [HomeController::class, 'index'])->name('layouts.home');

// Auth
Route::get('/register', [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register']);
Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login']);
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

// Games & mini-game
Route::get('/games', [GameController::class,'index'])->name('games.index');
Route::get('/games/{game}', [GameController::class,'show'])->name('games.show');

// mini-game page
Route::get('/mini-game', [MiniGameController::class,'index'])->name('mini.index');
Route::post('/mini-game/reward', [MiniGameController::class,'reward'])->name('mini.reward');

// topup
Route::middleware('auth')->group(function(){
    Route::get('/topup/{game}', [TopUpController::class,'show'])->name('topup.show');
    Route::post('/topup/{game}/process', [TopUpController::class,'process'])->name('topup.process');

    // transactions
    Route::get('/transactions', [TransactionController::class,'index'])->name('transactions.index');
    Route::get('/transactions/{tx}', [TransactionController::class,'show'])->name('transactions.show');
});
