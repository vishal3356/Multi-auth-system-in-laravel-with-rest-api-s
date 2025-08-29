<?php

use App\Http\Controllers\Admin\GalleryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController as AdminLogin;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ManageUserController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\VendorCategoryController;

// Admin login routes
Route::middleware('guest.admin')->group(function () {
    Route::get('/login', [AdminLogin::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLogin::class, 'login'])->name('login.post');
});

// Admin logout
Route::post('/logout', [AdminLogin::class, 'logout'])->middleware('auth:admin')->name('logout');

// Admin dashboard
Route::middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    /* routes for the user module start */
    Route::get('/users', [ManageUserController::class, 'usersManagements'])->name('users');
    Route::get('/create', [ManageUserController::class, 'create'])->name('add.user');
    Route::post('/store', [ManageUserController::class, 'store'])->name('users.store'); 
    Route::post('/check-email', [ManageUserController::class, 'checkEmail'])->name('check.email');
    Route::get('/users/{user}/edit', [ManageUserController::class, 'edit'])->name('users.edit'); // edit form
    Route::put('/users/{user}', [ManageUserController::class, 'update'])->name('users.update'); // update user
    Route::delete('/users/{user}', [ManageUserController::class, 'destroy'])->name('users.destroy');
    /* routes for the user module end */

    /* For blogs */
    Route::resource('blogs', BlogController::class);
    
    /* For gallery images */
    Route::resource('gallery',GalleryController::class)->only(['index','store','destroy']);
    
    /* For vendor categories */
    Route::post('/admin/categories/check-duplicate', [VendorCategoryController::class, 'checkDuplicate'])
    ->name('categories.checkDuplicate');

    Route::resource('categories', VendorCategoryController::class)
     ->parameters(['categories' => 'vendorCategory']);

    /* For admin profile page */
    Route::get('/profile', [AdminDashboard::class, 'viewProfile'])->name('view.profile');
    Route::put('/profile/update', [AdminDashboard::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [AdminDashboard::class, 'updatePassword'])->name('profile.password');
});