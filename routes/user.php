<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\Auth\LoginController as UserLogin;
use App\Http\Controllers\User\DashboardController as UserDashboard;

// User login routes
Route::middleware('guest.user')->group(function () {
    Route::get('/login', [UserLogin::class, 'showLoginForm'])->name('login');
    Route::post('/login', [UserLogin::class, 'login'])->name('login.post');
});

// User logout
Route::post('/logout', [UserLogin::class, 'logout'])->middleware('auth:web')->name('logout');

// User dashboard
Route::middleware('auth:web')->group(function () {
    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');
});