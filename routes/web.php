<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AcademicController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\NilaiController;
use App\Http\Controllers\Admin\PresensiSiswaController;

// ==========================================
// LANDING PAGE
// ==========================================

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/academic', [AcademicController::class, 'index'])->name('academic');
Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher');
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');


// ==========================================
// ADMIN
// ==========================================

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

Route::resource('/admin/academic-year', TahunAjaranController::class)
    ->names('admin.academic-year');

Route::resource('/admin/teachers', GuruController::class)
    ->names('admin.teacher');

Route::resource('/admin/students', SiswaController::class)
    ->names('admin.student');

Route::resource('/admin/class', KelasController::class)
    ->names('admin.class');

Route::resource('/admin/subjects', MataPelajaranController::class)
    ->names('admin.subject');

Route::resource('/admin/schedules', JadwalController::class)
    ->names('admin.schedule');

Route::resource('/admin/assessment', NilaiController::class)
    ->names('admin.assessment');

Route::resource('/admin/attendance', PresensiSiswaController::class)
    ->names('admin.attendance');