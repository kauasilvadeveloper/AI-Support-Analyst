<?php

use App\Http\Controllers\Agent\TicketController as AgentTicketController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $tickets = auth()->user()->tickets()->latest()->get();

        return view('dashboard', compact('tickets'));
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    //    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
});

Route::middleware(['auth', 'agent'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {
        Route::get('/tickets', [AgentTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{ticket}', [AgentTicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{ticket}/reply', [AgentTicketController::class, 'reply'])->name('tickets.reply');
    });
