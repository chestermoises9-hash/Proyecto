<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeliculaController;
use App\Http\Controllers\AuthController;

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); 
Route::post('/login', [AuthController::class, 'login'])->name('doLogin'); 
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); 

// Redirigir '/' al login
Route::get('/', function() {
    return redirect()->route('login');
});

// Rutas protegidas para películas
Route::middleware(['web'])->group(function () {
    Route::resource('peliculas', PeliculaController::class);
});
