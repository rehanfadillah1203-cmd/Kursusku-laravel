<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::redirect('/kursus', '/courses')->name('catalog.index');
Route::redirect('/pendaftaran', '/daftar');

// ===== Publik (tanpa login) =====
Route::get('/daftar', [PublicRegistrationController::class, 'create'])->name('registration.create');
Route::post('/daftar', [PublicRegistrationController::class, 'store'])->name('registration.store');

// ===== Autentikasi =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ===== Admin saja =====
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('courses', CourseController::class)->except(['index', 'show']);
    Route::get('/courses/export/csv', [ExportController::class, 'coursesCsv'])->name('courses.export.csv');
    Route::get('/courses/export/pdf', [ExportController::class, 'coursesPdf'])->name('courses.export.pdf');
    Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');
    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Audit log + export audit
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    Route::get('/audit-logs/export/csv', [ExportController::class, 'auditCsv'])->name('audit-logs.export.csv');
});

// ===== Admin dan Operator =====
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('/enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
    Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
    Route::get('/participants', [ParticipantController::class, 'index'])->name('participants.index');
    Route::get('/participants/export/csv', [ExportController::class, 'participantsCsv'])->name('participants.export.csv');
    Route::get('/participants/export/pdf', [ExportController::class, 'participantsPdf'])->name('participants.export.pdf');
    Route::get('/participants/{participant}/edit', [ParticipantController::class, 'edit'])->name('participants.edit');
    Route::put('/participants/{participant}', [ParticipantController::class, 'update'])->name('participants.update');

    // Export + analytics
    Route::get('/enrollments/export/csv', [ExportController::class, 'enrollmentsCsv'])->name('enrollments.export.csv');
    Route::get('/enrollments/export/pdf', [ExportController::class, 'enrollmentsPdf'])->name('enrollments.export.pdf');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
});

// ===== Publik: lihat kursus =====
Route::get('/courses/{course}/availability', function (int $course) {
    $availability = [
        1 => ['course' => 'Web Dasar', 'remaining' => 12],
        2 => ['course' => 'PHP Dasar', 'remaining' => 8],
        3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
    ];
    abort_unless(isset($availability[$course]), 404);

    return response()->json($availability[$course]);
})->name('courses.availability');

Route::resource('courses', CourseController::class)->only(['index', 'show']);