<?php

use App\Http\Controllers\ChargerController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ChargerController::class, 'index'])->name('home');
Route::get('/chargers/{slug}', [ChargerController::class, 'show'])->name('charger');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/team', [TeamController::class, 'index'])->name('team.index');
    Route::get('/team/chargers/new', [TeamController::class, 'create'])->name('team.create');
    Route::post('/team/chargers', [TeamController::class, 'store'])->name('team.store');
    Route::get('/team/chargers/{charger}', [TeamController::class, 'edit'])->name('team.edit');
    Route::put('/team/chargers/{charger}', [TeamController::class, 'update'])->name('team.update');
});
