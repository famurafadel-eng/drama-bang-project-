<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SeriesController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/series/{series:slug}', [SeriesController::class, 'show'])->name('series.show');
Route::get('/series/{series:slug}/episode/{episodeNumber}', [SeriesController::class, 'watch'])
    ->whereNumber('episodeNumber')
    ->name('series.watch');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::post('/series/{series:slug}/episode/{episodeNumber}/unlock', [SeriesController::class, 'unlock'])
        ->whereNumber('episodeNumber')
        ->name('series.unlock');
    Route::post('/series/{series:slug}/episode/{episodeNumber}/progress', [SeriesController::class, 'saveProgress'])
        ->whereNumber('episodeNumber')
        ->name('series.progress');
    Route::post('/series/{series:slug}/watchlist', [SeriesController::class, 'toggleWatchlist'])
        ->name('series.watchlist.toggle');

    Route::get('/watchlist', [SeriesController::class, 'watchlist'])->name('watchlist.index');

    Route::get('/top-up', [WalletController::class, 'index'])->name('wallet.top-up');
    Route::post('/top-up', [WalletController::class, 'topUp'])->name('wallet.top-up.store');
    Route::post('/top-up/claim-daily', [WalletController::class, 'claimDaily'])->name('wallet.claim-daily');

    Route::get('/profil', [WalletController::class, 'profile'])->name('profile.index');
    Route::post('/profil', [WalletController::class, 'updateProfile'])->name('profile.update');
});
