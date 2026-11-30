<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\EventController as AdminEvent;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistration;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/events');

// ---------- Publik (beranda daftar event & detail) ----------
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event:kode}', [EventController::class, 'show'])->name('events.show');

// ---------- Auth ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Mahasiswa ----------
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/events/{event:kode}/daftar', [RegistrationController::class, 'create'])->name('registrations.create');
    Route::post('/events/{event:kode}/daftar', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::get('/pendaftaran-saya', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::delete('/pendaftaran/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
});

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('events', AdminEvent::class)->except('show');
    Route::get('events/{event}/peserta', [AdminRegistration::class, 'index'])->name('registrations.index');
    Route::get('events/{event}/peserta/export', [AdminRegistration::class, 'export'])->name('registrations.export');
    Route::patch('pendaftaran/{registration}', [AdminRegistration::class, 'update'])->name('registrations.update');
});
