<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\AgentController;
use Illuminate\Support\Facades\Route;

Route::post('/api/agent/ping', [AgentController::class, 'ping'])->name('agent.ping');

// ─── Agent Ping (no auth — token based) ──────────────────────────────────────

// ─── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── Authenticated Routes ─────────────────────────────────────────────────────
Route::middleware(['auth', 'active.user'])->group(function () {

    // Dashboard — Owner + Manager dono dekh sakte hain
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/feed', [DashboardController::class, 'feed'])->name('dashboard.feed');
    Route::get('/devices/{device}/livekit-token', [DashboardController::class, 'livekitToken'])->name('dashboard.livekit-token');

    // ─── Owner Only ───────────────────────────────────────────────────────────
    Route::middleware('owner')->group(function () {

        // Teams
        Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
        Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
        Route::put('/teams/{team}', [TeamController::class, 'update'])->name('teams.update');
        Route::delete('/teams/{team}', [TeamController::class, 'destroy'])->name('teams.destroy');

        // Managers
        Route::get('/managers', [ManagerController::class, 'index'])->name('managers.index');
        Route::post('/managers', [ManagerController::class, 'store'])->name('managers.store');
        Route::put('/managers/{manager}', [ManagerController::class, 'update'])->name('managers.update');
        Route::delete('/managers/{manager}', [ManagerController::class, 'destroy'])->name('managers.destroy');
        Route::post('/managers/{manager}/toggle', [ManagerController::class, 'toggleActive'])->name('managers.toggle');

        // Devices
        Route::get('/devices', [DeviceController::class, 'index'])->name('devices.index');
        Route::post('/devices', [DeviceController::class, 'store'])->name('devices.store');
        Route::put('/devices/{device}', [DeviceController::class, 'update'])->name('devices.update');
        Route::delete('/devices/{device}', [DeviceController::class, 'destroy'])->name('devices.destroy');
        Route::post('/devices/{device}/regenerate-token', [DeviceController::class, 'regenerateToken'])->name('devices.regenerate-token');
        Route::get('/devices/{device}/token', [DeviceController::class, 'showToken'])->name('devices.token');
    });
});
