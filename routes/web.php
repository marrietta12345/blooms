<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BabyProfileController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdminController;

// ========== AUTHENTICATION ROUTES ==========
Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========== PROTECTED ROUTES ==========
Route::middleware('auth')->group(function () {
    
    // Dashboard - Redirect admin to admin panel
    Route::get('/dashboard', function () {
        // If user is admin, redirect to admin dashboard
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('dashboard');
    })->name('dashboard');
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Baby Profiles Routes
    Route::resource('baby-profiles', BabyProfileController::class);
    
    // Appointments Routes
    Route::resource('appointments', AppointmentController::class);
});

// ========== ADMIN ROUTES ==========
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Doctor Management
    Route::get('/doctors', [AdminController::class, 'doctors'])->name('doctors');
    Route::post('/doctors', [AdminController::class, 'storeDoctor'])->name('doctors.store');
    Route::get('/doctors/{id}/edit', [AdminController::class, 'editDoctor'])->name('doctors.edit');
    Route::put('/doctors/{id}', [AdminController::class, 'updateDoctor'])->name('doctors.update');
    Route::delete('/doctors/{id}', [AdminController::class, 'deleteDoctor'])->name('doctors.delete');
    
    // Appointment Management
    Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments');
    Route::patch('/appointments/{id}/status', [AdminController::class, 'updateAppointmentStatus'])->name('appointments.update-status');
    Route::delete('/appointments/{id}', [AdminController::class, 'deleteAppointment'])->name('appointments.delete');
});

// FAQ Route
Route::get('/faq', function () {
    return view('faq');
})->name('faq');

// ========== DOCTOR ROUTES ==========
Route::middleware(['auth', 'doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
    Route::get('/appointments', [DoctorController::class, 'appointments'])->name('appointments');
    Route::get('/appointments/{id}', [DoctorController::class, 'showAppointment'])->name('appointment.show');
    Route::patch('/appointments/{id}/status', [DoctorController::class, 'updateAppointmentStatus'])->name('appointment.update-status');
    Route::post('/appointments/{id}/notes', [DoctorController::class, 'saveMedicalNotes'])->name('appointment.save-notes');
    Route::get('/patients', [DoctorController::class, 'patients'])->name('patients');
    Route::get('/patients/{id}', [DoctorController::class, 'showPatient'])->name('patient.show');
    Route::get('/profile', [DoctorController::class, 'profile'])->name('profile');
    Route::put('/profile', [DoctorController::class, 'updateProfile'])->name('profile.update');
});