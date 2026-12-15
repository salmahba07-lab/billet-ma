<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\PaymentController;
use App\Models\Event;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome', ['events' => Event::with('ticketTypes')->where('status', 'approved')->where('starts_at', '>', now())->orderBy('starts_at')->get()]))->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.store');
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.store');
});
Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::post('/evenements/{event}/checkout', [PaymentController::class, 'checkout'])->name('payments.checkout');
    Route::get('/paiement/succes', [PaymentController::class, 'success'])->name('payments.success');
    Route::get('/paiement/annule/{booking}', [PaymentController::class, 'cancel'])->name('payments.cancel');
});
Route::middleware('auth')->prefix('administration')->name('admin.')->group(function () {
    Route::get('/evenements', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/evenements/{event}/accepter', [AdminController::class, 'approve'])->name('events.approve');
    Route::post('/evenements/{event}/refuser', [AdminController::class, 'reject'])->name('events.reject');
});
Route::middleware(['auth'])->prefix('organisateur')->name('organizer.')->group(function () {
    Route::get('/tableau-de-bord', [OrganizerController::class, 'dashboard'])->name('dashboard');
    Route::post('/evenements', [OrganizerController::class, 'storeEvent'])->name('events.store');
});
