<?php

use Illuminate\Support\Facades\Route;

// Sin rutas web por ahora.
Route::get('/', function () {
    return response()->json(['message' => 'MiniLiga API funcionando correctamente 🚀']);
});
