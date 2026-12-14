<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrganizerController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.store');
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.store');
});
Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware(['auth'])->prefix('organisateur')->name('organizer.')->group(function () {
    Route::get('/tableau-de-bord', [OrganizerController::class, 'dashboard'])->name('dashboard');
    Route::post('/evenements', [OrganizerController::class, 'storeEvent'])->name('events.store');
});
