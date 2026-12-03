<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicRegistrationController;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;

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

    // DASHBOARD
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalCourses'      => Course::count(),
            'openCourses'       => Course::where('status', 'open')->count(),
            'totalParticipants' => Participant::count(),
            'totalEnrollments'  => Enrollment::count(),
            'latestEnrollments' => Enrollment::with(['participant', 'course'])
                                    ->latest()->take(5)->get(),
        ]);
    })->name('dashboard');

    // TAMBAH DAN EDIT COURSE
    Route::resource('courses', CourseController::class)
        ->only(['create', 'store', 'edit', 'update']);

    // ENROLLMENT: lihat dan tambah
    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);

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
// KHUSUS ADMIN: hapus course
// ======================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');
});

// ======================================
// DETAIL KURSUS PUBLIK
// LETAKKAN PALING AKHIR, SETELAH /courses/create
// ======================================

Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->name('courses.show');