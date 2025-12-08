<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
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
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/dashboard', function () {
    return "Halaman Dashboard User (Segera Hadir)";
})->name('user.dashboard');

// Donation Routes
Route::post('/donations', [DonationController::class, 'store'])->name('donations.store');

// Admin Auth
Route::get('/admin', function () {
    return redirect()->to(route('admin.login'));
})->name('admin.redirect');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Protected Routes (Create a simple middleware to check session token)
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'ensure.api.token'], function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD Projects
    Route::get('/projects', [AdminController::class, 'projects'])->name('projects.index');
    Route::get('/projects/create', [AdminController::class, 'create'])->name('projects.create'); // Form Buat
    Route::post('/projects', [AdminController::class, 'store'])->name('projects.store'); // Simpan
    Route::get('/projects/{id}/edit', [AdminController::class, 'edit'])->name('projects.edit'); // Form Edit
    Route::put('/projects/{id}', [AdminController::class, 'update'])->name('projects.update'); // Update
    Route::delete('/projects/{id}', [AdminController::class, 'destroy'])->name('projects.destroy'); // Hapus

    // Update Progress Project
    Route::post('/projects/{id}/updates', [AdminController::class, 'storeUpdate'])->name('projects.add-update');

    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::post('/users/{id}/verify', [AdminController::class, 'verifyUser'])->name('users.verify');
});
