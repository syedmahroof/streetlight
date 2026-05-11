<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\CitizenOtpController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ComplaintReplyController;
use App\Http\Controllers\ComplaintUpvoteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\RepresentativeController;
use App\Http\Controllers\RepresentativeDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// ── Locale switcher ────────────────────────────────────────────────────────────
Route::post('/locale', LocaleController::class)->name('locale.switch');

// ── Citizen: Phone + OTP auth ──────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [CitizenOtpController::class, 'create'])->name('login');
    Route::post('/login/otp/send', [CitizenOtpController::class, 'sendOtp'])->name('otp.send');
    Route::post('/login/otp/verify', [CitizenOtpController::class, 'verifyOtp'])->name('otp.verify');
});

// ── Representative / Admin: Email + password ───────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/staff/login', [LoginController::class, 'create'])->name('staff.login');
    Route::post('/staff/login', [LoginController::class, 'store'])->name('staff.login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ── Public representative pages ────────────────────────────────────────────
Route::get('/representatives', [RepresentativeController::class, 'index'])->name('representatives.index');
Route::get('/representatives/{representative}', [RepresentativeController::class, 'show'])->name('representatives.show');

// ── Public complaints (read + create — open to all, including anonymous) ───
Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
Route::get('/complaints/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');

// ── Auth-only complaint actions ────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::delete('/complaints/{complaint}', [ComplaintController::class, 'destroy'])->name('complaints.destroy');
    Route::post('/complaints/{complaint}/upvote', [ComplaintUpvoteController::class, 'toggle'])->name('complaints.upvote');
    Route::post('/complaints/{complaint}/replies', [ComplaintReplyController::class, 'store'])->name('complaints.replies.store');
});

// ── Representative dashboard ───────────────────────────────────────────────
Route::middleware(['auth', 'role:representative'])->prefix('dashboard/representative')->name('representative.')->group(function () {
    Route::get('/', [RepresentativeDashboardController::class, 'index'])->name('dashboard');
    Route::patch('/complaints/{complaint}/status', [RepresentativeDashboardController::class, 'updateStatus'])->name('complaints.status');
    Route::post('/complaints/{complaint}/reply', [RepresentativeDashboardController::class, 'reply'])->name('complaints.reply');
});

// ── Admin dashboard ────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('dashboard/admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/complaints', [AdminController::class, 'complaints'])->name('complaints');
    Route::patch('/complaints/{complaint}/status', [ComplaintController::class, 'update'])->name('complaints.status');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
});
