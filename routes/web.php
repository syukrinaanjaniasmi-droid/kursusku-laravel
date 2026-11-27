
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;


// ======================================
// HALAMAN UTAMA / BERANDA
// ======================================
Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ======================================
// HALAMAN KURSUS
// ======================================
Route::resource('courses', CourseController::class);


// ======================================
// CEK KETERSEDIAAN KURSUS
// ======================================
Route::get('/courses/{course}/availability',
    [EnrollmentController::class, 'availability'])
    ->name('courses.availability');


// ======================================
// HALAMAN PENDAFTARAN
// ======================================
Route::resource('enrollments', EnrollmentController::class)
    ->only(['index', 'create', 'store']);


// ======================================
// HALAMAN LOGIN
// ======================================
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


// ======================================
// HALAMAN SETELAH LOGIN
// ======================================
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


    // PROFIL SAYA
    Route::get('/profil', [AuthController::class, 'profile'])
        ->name('profile');


    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // GANTI PASSWORD
    Route::post('/ganti-password', [AuthController::class, 'changePassword'])
        ->name('password.change');

});
