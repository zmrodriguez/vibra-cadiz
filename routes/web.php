<?php

use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Rutas públicas (Catálogo y Detalle)
Route::get('/', [EventController::class, 'index'])->name('events.index');
Route::get('/eventos/{event}', [EventController::class, 'show'])->name('events.show');

// Panel principal de Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rutas de usuarios autenticados (Perfil y Entradas)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/mis-entradas', [TicketController::class, 'index'])->name('tickets.index');
    Route::post('/eventos/{event}/reservar', [TicketController::class, 'store'])->name('tickets.store');
    Route::patch('/mis-entradas/{ticket}/cancelar', [TicketController::class, 'cancel'])->name('tickets.cancel');
});

// Rutas de Administración
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('events', AdminEventController::class)->except(['show']);
});

require __DIR__.'/auth.php';