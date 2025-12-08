<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// --- PUBLIC ROUTES ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Projects (Public View)
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');

// --- AUTHENTICATION ROUTES ---
// Register
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- USER PROTECTED ROUTES ---
// (Anda bisa menambahkan middleware khusus user di sini jika perlu, misal 'auth.user')
// Saat ini kita biarkan terbuka dan dicek via Session di Controller
Route::get('/dashboard', [HomeController::class, 'userDashboard'])->name('user.dashboard');

// Donation Process
// PENTING: Route ini harus bisa diakses. Pastikan form di view mengarah ke route('donations.store') dengan method POST.
Route::post('/donations', [DonationController::class, 'store'])->name('donations.store');


// --- ADMIN ROUTES ---
// Redirect /admin to login
Route::get('/admin', function () {
    return redirect()->route('home');
});

// Admin Dashboard & Management (Protected)
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'ensure.api.token'], function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // 1. Projects Management
    Route::get('/projects', [AdminController::class, 'projects'])->name('projects.index');
    Route::get('/projects/create', [AdminController::class, 'create'])->name('projects.create');
    Route::post('/projects', [AdminController::class, 'store'])->name('projects.store');
    Route::get('/projects/{id}/edit', [AdminController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{id}', [AdminController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{id}', [AdminController::class, 'destroy'])->name('projects.destroy');

    // Project Updates (Kabar Terbaru)
    Route::post('/projects/{id}/updates', [AdminController::class, 'storeUpdate'])->name('projects.add-update');

    // 2. User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::post('/users/{id}/verify', [AdminController::class, 'verifyUser'])->name('users.verify');

    // 3. Donation Verification (BARU)
    // List Donasi
    Route::get('/donations', [AdminController::class, 'donations'])->name('donations.index');
    // Proses Verifikasi (Terima/Tolak)
    Route::put('/donations/{id}/status', [AdminController::class, 'updateDonationStatus'])->name('donations.status');
});
