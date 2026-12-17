<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SymptomController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Mail;

// Public Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    
    // Symptom Checker
    Route::get('/symptom-checker', [SymptomController::class, 'index'])->name('symptoms.index');
    Route::post('/symptoms-check', [SymptomController::class, 'checkSymptoms'])->name('symptoms.check');
    Route::get('/get-symptom-json', [SymptomController::class, 'getSymptomDataJson'])->name('symptom.json');

    // History
    Route::get('/diagnostic-history', [SymptomController::class, 'diagnosticHistory'])->name('diagnostic.history');
    Route::post('/save-diagnostic', [HistoryController::class, 'store']);

    // Profile & Misc
    Route::get('/profile/settings', [SymptomController::class, 'profileSettings'])->name('profile.settings');
    
    // Ye hain wo 3 links jo aapne nav mein use kiye hain
    Route::get('/healthy-tips', [AdminController::class, 'tips'])->name('healthy.tips');
    Route::get('/hospitals', [AdminController::class, 'hospitals'])->name('hospitals.map');
    Route::get('/pill-reminders', [AdminController::class, 'reminders'])->name('pill.reminders');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'showUsers'])->name('users');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('deleteUser');
    Route::get('/active-users', [AdminController::class, 'activeUsers'])->name('active.users');
    Route::get('/tips', [AdminController::class, 'tips'])->name('tips');
    Route::get('/hospitals', [AdminController::class, 'hospitals'])->name('hospitals');
   Route::get('/pill-reminders', [AdminController::class, 'reminders'])->name('reminders');
    
});