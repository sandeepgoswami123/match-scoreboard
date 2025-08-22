<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScoreboardController;

Route::get('/match/{id}/scoreboard', [ScoreboardController::class, 'show']);
