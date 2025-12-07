<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdminController;

// ---------- DEFAULT ----------
Route::get('/', function () {
    if (session()->has('user_id')) {
        return session('user_role') === 'admin'
            ? redirect('/admin/dashboard')
            : redirect('/dashboard');
    }
    return redirect('/login');
});

// ---------- AUTH ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// ---------- USER DASHBOARD ----------
Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->name('dashboard');

// User creates appointment
Route::post('/appointments', [AppointmentController::class, 'store'])
    ->name('appointments.store');

// User cancels their appointment
Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])
    ->name('appointments.destroy');


// ---------- ADMIN ROUTES ----------
Route::prefix('admin')->middleware([])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Users
    Route::get('/users', [AdminController::class, 'users'])
        ->name('admin.users');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])
        ->name('admin.users.delete');

    // Services
    Route::get('/services', [AdminController::class, 'services'])
        ->name('admin.services');
    Route::post('/services', [AdminController::class, 'storeService'])
        ->name('admin.services.store');
    Route::delete('/services/{id}', [AdminController::class, 'deleteService'])
        ->name('admin.services.delete');

    // Appointments
    Route::get('/appointments', [AdminController::class, 'appointments'])
        ->name('admin.appointments');
    Route::delete('/appointments/{id}', [AdminController::class, 'deleteAppointment'])
        ->name('admin.appointments.delete');
});
