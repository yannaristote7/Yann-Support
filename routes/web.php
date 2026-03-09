<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\IsAdmin;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\NotificationController;

use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\Auth\ClientRegisterController;

use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Agent\TicketController as AgentTicketController;
use App\Http\Controllers\Client\TicketController as ClientTicketController;
use App\Http\Controllers\Admin\ClientController as ClientController;
use GuzzleHttp\Client;

// 🌐 Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// 🔁 Redirection automatique selon le rôle après login
Route::get('/redirect-by-role', function () {
    $user = Auth::user();

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'agent' => redirect()->route('agent.dashboard'),
        
        default => redirect()->route('client.tickets.index'),
    };
})->middleware('auth')->name('redirect.role');

// ✅ Ajoute ici les routes personnalisées pour l'inscription client
Route::get('/register/client', [ClientRegisterController::class, 'showForm'])->name('client.register');
Route::post('/register/client', [ClientRegisterController::class, 'submit'])->name('client.register.submit');

// 🧑 Dashboard générique (peu utilisé, mais maintenu)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 🔐 Espace authentifié (profil, création ticket, notif)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');

    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])
        ->name('notifications.read');
});

// 👑 Espace Admin
Route::middleware(['auth', IsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{ticket}', [AdminTicketController::class, 'show'])->name('tickets.show');
        Route::patch('/tickets/{ticket}/status', [AdminTicketController::class, 'updateStatus'])->name('tickets.updateStatus');
        Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');

        // Gestion des agents
        Route::resource('agents', AgentController::class)->except(['show']);
        Route::post('/agents/{agent}/reset-password', [AgentController::class, 'resetPassword'])
            ->name('agents.reset-password');

        // Gestion des services
        Route::resource('services', ServiceController::class)->except(['show']);

        // (Optionnel) Tickets à centraliser pour admin
        Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{ticket}', [AdminTicketController::class, 'show'])->name('tickets.show');
        Route::patch('/tickets/{ticket}/status', [AdminTicketController::class, 'updateStatus'])->name('tickets.updateStatus');
        
    });

// 👨‍💼 Espace Agent
Route::middleware(['auth'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/tickets', [AgentTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [AgentTicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/respond', [AgentTicketController::class, 'respond'])->name('tickets.respond');
    Route::get('/dashboard', fn () => view('agent.dashboard'))->name('dashboard');
});

// 👤 Espace Client
Route::middleware(['auth'])->prefix('client')->name('client.')->group(function () {
    Route::get('/tickets', [ClientTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [ClientTicketController::class, 'show'])->name('tickets.show');
    Route::get('/register/client', [ClientRegisterController::class, 'showForm'])->name('client.register');
    Route::post('/register/client', [ClientRegisterController::class, 'submit'])->name('client.register.submit');
});
require __DIR__.'/auth.php';


