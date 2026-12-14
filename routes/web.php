<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AcademicController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\NilaiController;
use App\Http\Controllers\Admin\PresensiSiswaController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/academic', [AcademicController::class, 'index'])->name('academic');
Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher');
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
// Route::resource('/admin/academic-year', TahunAjaranController::class)->names('admin.academic-year');
// Route::resource('/admin/teachers', GuruController::class)->names('admin.teacher');
// Route::resource('/admin/students', SiswaController::class)->names('admin.student');
// Route::resource('/admin/class', KelasController::class)->names('admin.class');
// Route::resource('/admin/subjects', MataPelajaranController::class)->names('admin.subject');
// Route::resource('/admin/schedules', JadwalController::class)->names('admin.schedule');
// Route::resource('/admin/assessment', NilaiController::class)->names('admin.assessment');
// Route::resource('/admin/attendance', PresensiSiswaController::class)->names('admin.attendance');
// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
// Route::post('/login', [AuthController::class, 'login'])->name('login.post');
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard & Modul Admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('/academic-year', TahunAjaranController::class)->names('academic-year');
        Route::resource('/teachers', GuruController::class)->names('teacher');
        Route::resource('/students', SiswaController::class)->names('student');
        Route::resource('/class', KelasController::class)->names('class');
        Route::resource('/subjects', MataPelajaranController::class)->names('subject');
        Route::resource('/schedules', JadwalController::class)->names('schedule');
        Route::resource('/assessment', NilaiController::class)->names('assessment');
        Route::resource('/attendance', PresensiSiswaController::class)->names('attendance');
    });

    // // Dashboard Guru
    // Route::prefix('guru')->name('guru.')->group(function () {
    //     Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
    // });

    // // Dashboard Siswa
    // Route::prefix('siswa')->name('siswa.')->group(function () {
    //     Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    // });
});
