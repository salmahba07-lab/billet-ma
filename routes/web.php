<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TicketController;
use App\Models\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', fn () => view('welcome', [
    'events' => Event::with('ticketTypes')->where('status', 'approved')->where('starts_at', '>', now())->orderBy('starts_at')->limit(12)->get(),
    'allEventsPage' => false,
]))->name('home');
Route::get('/agenda', function (\Illuminate\Http\Request $request) {
    $categories = [
        'concert' => 'Concerts & musique',
        'festival' => 'Festivals & traditions',
        'art' => 'Art & expositions',
        'museum' => 'Musées & Patrimoine',
        'cinema' => 'Cinéma & projections',
    ];
    $query = Event::with('ticketTypes')->where('status', 'approved')->where('starts_at', '>', now());
    if (isset($categories[$request->query('category')])) {
        $query->where('category', $categories[$request->query('category')]);
    }
    if ($term = trim((string) $request->query('q', ''))) {
        $query->where(function ($builder) use ($term) {
            $builder->where('title', 'like', "%{$term}%")
                ->orWhere('category', 'like', "%{$term}%")
                ->orWhere('city', 'like', "%{$term}%")
                ->orWhere('venue', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }
    return view('welcome', ['events' => $query->orderBy('starts_at')->paginate(12)->withQueryString(), 'allEventsPage' => true]);
})->name('events.index');
Route::get('/evenements/{event}/affiche', function (Event $event) {
    abort_unless($event->status === 'approved' && $event->poster_path, 404);

    return Storage::disk('public')->response($event->poster_path);
})->name('events.poster');
Route::get('/paiement/succes', [PaymentController::class, 'success'])->name('payments.success');
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.store');
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.store');
});
Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::post('/evenements/{event}/checkout', [PaymentController::class, 'checkout'])->name('payments.checkout');
    Route::get('/paiement/annule/{booking}', [PaymentController::class, 'cancel'])->name('payments.cancel');
    Route::get('/mes-billets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/mes-billets/{ticket}/qr', [TicketController::class, 'qr'])->name('tickets.qr');
    Route::get('/controleur/scanner', [TicketController::class, 'scanner'])->name('tickets.scanner');
    Route::post('/controleur/scanner/valider', [TicketController::class, 'validateScan'])->name('tickets.validate');
});
Route::middleware('auth')->prefix('administration')->name('admin.')->group(function () {
    Route::get('/evenements', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/evenements/{event}/accepter', [AdminController::class, 'approve'])->name('events.approve');
    Route::post('/evenements/{event}/refuser', [AdminController::class, 'reject'])->name('events.reject');
    Route::delete('/evenements/{event}', [AdminController::class, 'destroy'])->name('events.destroy');
});
Route::middleware(['auth'])->prefix('organisateur')->name('organizer.')->group(function () {
    Route::get('/tableau-de-bord', [OrganizerController::class, 'dashboard'])->name('dashboard');
    Route::post('/evenements', [OrganizerController::class, 'storeEvent'])->name('events.store');
});
