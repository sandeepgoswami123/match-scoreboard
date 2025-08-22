<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\PlayerController;
use App\Http\Controllers\Admin\MatchVollyController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Frontend\MatchController;

Route::get('/match/{id}', [MatchController::class, 'show'])->name('match.show');
Route::redirect('/', '/scoreboard');

// Frontend
Route::get('/', [FrontendController::class, 'index'])->name('frontend.home');
Route::get('/scoreboard', [FrontendController::class, 'index'])->name('frontend.index');
Route::get('/scoreboard/{match}', [FrontendController::class, 'show'])->name('frontend.show');

// Admin
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('teams', TeamController::class);
    Route::resource('players', PlayerController::class);
    Route::resource('matches', MatchVollyController::class);
    Route::post('matches/{match}/set/{setNo}', [MatchVollyController::class, 'updateSet'])->name('matches.set.update');
    Route::post('matches/{match}/stats/{teamId}', [MatchVollyController::class, 'updateStats'])->name('matches.stats.update');
});
