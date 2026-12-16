<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AcademicController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MidtransWebhookController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\NilaiController;
use App\Http\Controllers\Admin\PresensiSiswaController;
use App\Http\Controllers\Admin\TagihanSppController;
use App\Http\Controllers\Admin\PembayaranSppController;

// Teacher Controllers
use App\Http\Controllers\Teacher\ScheduleController;
use App\Http\Controllers\Teacher\SchoolClassController;
use App\Http\Controllers\Teacher\StudentController;
use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Teacher\AssessmentController;
use App\Http\Controllers\Teacher\ProfileController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;

// Student Controllers
use App\Http\Controllers\Student\ScheduleController as StudentScheduleController;
use App\Http\Controllers\Student\AttendanceController as StudentAttendanceController;
use App\Http\Controllers\Student\AssessmentController as StudentAssessmentController;
use App\Http\Controllers\Student\ProfileController as StudentProfileController;
use App\Http\Controllers\Student\TagihanSppController as StudentTagihanSppController;
use App\Http\Controllers\Student\PembayaranSppController as StudentPembayaranSppController;
use App\Http\Controllers\Student\CheckoutSppController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;


// ==========================================
// LANDING PAGE
// ==========================================

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/academic', [AcademicController::class, 'index'])->name('academic');
Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher');
Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');


// ==========================================
// AUTENTIKASI
// ==========================================

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');


// ==========================================
// MIDTRANS WEBHOOK
// ==========================================

Route::post('/midtrans/notification', [MidtransWebhookController::class, 'handle'])
    ->name('midtrans.notification');


// ==========================================
// ROUTE YANG MEMERLUKAN LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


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

    // SPP Admin
    Route::resource('/admin/tagihan-spp', TagihanSppController::class)
        ->names('admin.tagihan-spp')
        ->only(['index', 'create', 'store']);

    Route::resource('/admin/pembayaran-spp', PembayaranSppController::class)
        ->names('admin.pembayaran-spp')
        ->only(['index']);

    Route::get('/admin/pembayaran-spp/laporan', [PembayaranSppController::class, 'report'])
        ->name('admin.pembayaran-spp.report');


    // ==========================================
    // TEACHER
    // ==========================================

    Route::prefix('/teacher')->name('teacher.')->group(function () {
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');

        Route::get('/schedule', [ScheduleController::class, 'index'])
            ->name('schedule.index');

        Route::get('/school-class', [SchoolClassController::class, 'index'])
            ->name('school-class.index');

        Route::get('/school-class/{id}', [SchoolClassController::class, 'show'])
            ->name('school-class.show');

        Route::get('/students', [StudentController::class, 'index'])
            ->name('student.index');

        Route::get('/attendance', [AttendanceController::class, 'index'])
            ->name('attendance.index');

        Route::get('/attendance/{jadwal}/create', [AttendanceController::class, 'create'])
            ->name('attendance.create');

        Route::post('/attendance/{jadwal}', [AttendanceController::class, 'store'])
            ->name('attendance.store');

        Route::get('/attendance/report', [AttendanceController::class, 'report'])
            ->name('attendance.report');

        Route::get('/assessment', [AssessmentController::class, 'index'])
            ->name('assessment.index');

        Route::get('/assessment/{jadwal}/create', [AssessmentController::class, 'create'])
            ->name('assessment.create');

        Route::post('/assessment/{jadwal}', [AssessmentController::class, 'store'])
            ->name('assessment.store');

        Route::get('/assessment/report', [AssessmentController::class, 'report'])
            ->name('assessment.report');

        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('profile.index');
    });


    // ==========================================
    // STUDENT
    // ==========================================

    Route::prefix('/student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

        Route::get('/schedule', [StudentScheduleController::class, 'index'])
            ->name('schedule.index');

        Route::get('/attendance', [StudentAttendanceController::class, 'index'])
            ->name('attendance.index');

        Route::get('/assessment', [StudentAssessmentController::class, 'index'])
            ->name('assessment.index');

        Route::get('/assessment/report', [StudentAssessmentController::class, 'report'])
            ->name('assessment.report');

        Route::get('/profile', [StudentProfileController::class, 'index'])
            ->name('profile.index');

        // Tagihan SPP
        Route::get('/tagihan-spp', [StudentTagihanSppController::class, 'index'])
            ->name('tagihan-spp.index');

        // Riwayat Pembayaran SPP
        Route::resource('/riwayat-pembayaran', StudentPembayaranSppController::class)
            ->names('riwayat-pembayaran')
            ->only(['index']);

        // Checkout Pembayaran SPP
        Route::post('/tagihan-spp/{id}/bayar', [CheckoutSppController::class, 'store'])
            ->name('tagihan-spp.bayar');
    });

});
