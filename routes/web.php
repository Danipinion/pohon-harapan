<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/random', [ProjectController::class, 'random'])->name('projects.random');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');

// Donation Routes
Route::post('/donations', [DonationController::class, 'store'])->name('donations.store');

// Admin Auth
Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('login');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

// Admin Protected Routes (Create a simple middleware to check session token)
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'ensure.api.token'], function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/projects', [AdminController::class, 'projects'])->name('projects.index');
});
