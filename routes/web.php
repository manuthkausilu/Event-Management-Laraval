<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Ticket\TicketController;
use App\Models\Event;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
	// load paginated events for user dashboard
	$events = Event::latest()->paginate(6);
    return view('dashboard', compact('events'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'admin'])->name('admin.dashboard');

// normal user register
Route::get('/register/user', [RegisteredUserController::class, 'showUserRegisterForm'])
    ->name('register.user');

Route::post('/register/user', [RegisteredUserController::class, 'storeUser']);

// admin register
Route::get('/register/admin', [RegisteredUserController::class, 'showAdminRegisterForm'])
    ->name('register.admin');

Route::post('/register/admin', [RegisteredUserController::class, 'storeAdmin']);


Route::middleware('auth')->group(function () {

    // profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ticket routes
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/events/{eventId}/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
});

Route::middleware(['auth','admin'])->group(function () {

    // event manage routes
    Route::get('/admin/events', [EventController::class, 'index'])->name('admin.events.index');
    Route::get('/admin/events/create', [EventController::class, 'create'])->name('admin.events.create');
    Route::post('/admin/events', [EventController::class, 'store'])->name('admin.events.store');
    Route::get('/admin/events/{event}/edit', [EventController::class, 'edit'])->name('admin.events.edit');
    Route::put('/admin/events/{event}', [EventController::class, 'update'])->name('admin.events.update');
    Route::delete('/admin/events/{event}', [EventController::class, 'destroy'])->name('admin.events.destroy');
});

Route::get('/{eventId}/show', [EventController::class, 'show'])->name('show');

require __DIR__.'/auth.php';

