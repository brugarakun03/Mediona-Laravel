<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\UserController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;

// --- GUEST ROUTES ---
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); // <--- ISA LANG DAPAT TO
Route::post('/login', [AuthController::class, 'login']);

// --- AUTH MIDDLEWARE GROUP (Dito nakalagay ang mga kailangan ng login) ---
Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'showdashboard'])->name('dashboard');

    // USERS MANAGEMENT
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // FOOD / MENU MANAGEMENT
    Route::get('/food', [FoodController::class, 'index'])->name('food.index');
    Route::get('/menu', [FoodController::class, 'index'])->name('menu.index'); 
    Route::post('/food', [FoodController::class, 'store'])->name('food.store');
    Route::put('/food/{id}', [FoodController::class, 'update'])->name('food.update');
    Route::delete('/food/{id}', [FoodController::class, 'destroy'])->name('food.destroy');

    // PROFILE
   // PROFILE
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');
Route::post('/logout', [ProfileController::class, 'logout'])->name('logout'); // <-- INILIPAT
   
});

