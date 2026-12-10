<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AnalyticsController;    // BARU
use App\Http\Controllers\ParticipantController;  // BARU

// ======================================
// HALAMAN UTAMA
// ======================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// ======================================
// HALAMAN PUBLIK (tanpa login)
// ======================================

Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');

Route::get('/courses/{course}/availability', [EnrollmentController::class, 'availability'])
    ->name('courses.availability');

// Registrasi visitor
Route::get('/registrasi', [PublicRegistrationController::class, 'create'])
    ->name('public.registration.create');

Route::post('/registrasi', [PublicRegistrationController::class, 'store'])
    ->name('public.registration.store');

// ======================================
// LOGIN
// ======================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// ======================================
// ADMIN DAN OPERATOR
// ======================================

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    // DASHBOARD ANALITIK (DIUBAH: sebelumnya closure)
    Route::get('/dashboard', [AnalyticsController::class, 'index'])
        ->name('dashboard');

    // TAMBAH DAN EDIT COURSE
    Route::resource('courses', CourseController::class)
        ->only(['create', 'store', 'edit', 'update']);

    // ENROLLMENT: lihat dan tambah
    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);

    // PESERTA: lihat dan edit (BARU)
    Route::resource('participants', ParticipantController::class)
        ->only(['index', 'edit', 'update']);

    // PROFIL
    Route::get('/profil', [AuthController::class, 'profile'])
        ->name('profile');

    // GANTI PASSWORD
    Route::post('/ganti-password', [AuthController::class, 'changePassword'])
        ->name('password.change');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// ======================================
// KHUSUS ADMIN: hapus data dan audit log
// ======================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // Hapus course
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');

    // Hapus peserta (BARU)
    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])
        ->name('participants.destroy');

    // Hapus enrollment (BARU)
    Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])
        ->name('enrollments.destroy');

    // Audit log (DIUBAH: dipindah ke sini supaya hanya admin)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs');
    });
});

// ======================================
// DETAIL KURSUS PUBLIK
// LETAKKAN PALING AKHIR, SETELAH /courses/create
// ======================================

Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->name('courses.show');