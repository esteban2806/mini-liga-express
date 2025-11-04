<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\StandingController;

// Rutas para equipos
Route::get('/teams', [TeamController::class, 'index']);
Route::post('/teams', [TeamController::class, 'store']);

// Rutas para partidos (modelo Game, pero ruta /matches)
Route::get('/matches', [GameController::class, 'index']);
Route::post('/matches/{id}/result', [GameController::class, 'reportResult']);

// Rutas para clasificación
Route::get('/standings', [StandingController::class, 'index']);
Route::delete('/teams/{id}', [TeamController::class, 'destroy']);
