<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});
Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::view('/admin', 'dashboard', [
        'title' => 'Admin',
    ])
        ->middleware(EnsureUserRole::class.':admin')->name('admin.dashboard');
    Route::prefix('admin')->name('admin.')->middleware(EnsureUserRole::class.':admin')->group(function (): void {
        Route::resource('kamar', RoomController::class)
            ->parameters(['kamar' => 'room'])
            ->names('rooms')
            ->only(['index', 'create', 'store', 'edit', 'update']);
    });
    Route::view('/penghuni', 'dashboard', [
        'title' => 'Penghuni',
    ])
        ->middleware(EnsureUserRole::class.':penghuni')->name('penghuni.dashboard');
});
