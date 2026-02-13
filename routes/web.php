<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Teacher\StudentController;
use App\Http\Controllers\Teacher\ReadingSessionController;
use App\Http\Controllers\Teacher\ReportController;
use App\Http\Controllers\Admin\ManageTeacherController;
use App\Http\Controllers\Admin\AdminStudentController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\ClassController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group.
|
*/

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes (accessible when not authenticated)
Route::middleware('guest')->group(function () {
    // Registration routes
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Login routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Password reset routes (placeholder)
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // -----------------------------------------------------------------------
    // Admin Routes
    // -----------------------------------------------------------------------

    // Admin Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');

    // Admin - Manage Teachers
    Route::get('/admin/teachers', [ManageTeacherController::class, 'index'])->name('admin.teachers');
    Route::get('/admin/teachers/create', [ManageTeacherController::class, 'create'])->name('admin.teachers.create');
    Route::post('/admin/teachers', [ManageTeacherController::class, 'store'])->name('admin.teachers.store');
    Route::get('/admin/teachers/{teacher}', [ManageTeacherController::class, 'show'])->name('admin.teachers.show');
    Route::get('/admin/teachers/{teacher}/edit', [ManageTeacherController::class, 'edit'])->name('admin.teachers.edit');
    Route::put('/admin/teachers/{teacher}', [ManageTeacherController::class, 'update'])->name('admin.teachers.update');
    Route::delete('/admin/teachers/{teacher}', [ManageTeacherController::class, 'destroy'])->name('admin.teachers.destroy');

    // Admin - All Students (read-only)
    Route::get('/admin/students', [AdminStudentController::class, 'index'])->name('admin.students');
    Route::get('/admin/students/{student}', [AdminStudentController::class, 'show'])->name('admin.students.show');

    // Admin - All Reports (read-only)
    Route::get('/admin/reports', [AdminReportController::class, 'index'])->name('admin.reports');
    Route::get('/admin/reports/{report}', [AdminReportController::class, 'show'])->name('admin.reports.show');

    // Admin - Class Management
    Route::get('/admin/classes', [ClassController::class, 'index'])->name('admin.classes');
    Route::get('/admin/classes/create', [ClassController::class, 'create'])->name('admin.classes.create');
    Route::post('/admin/classes', [ClassController::class, 'store'])->name('admin.classes.store');
    Route::get('/admin/classes/{class}', [ClassController::class, 'show'])->name('admin.classes.show');
    Route::get('/admin/classes/{class}/edit', [ClassController::class, 'edit'])->name('admin.classes.edit');
    Route::put('/admin/classes/{class}', [ClassController::class, 'update'])->name('admin.classes.update');
    Route::delete('/admin/classes/{class}', [ClassController::class, 'destroy'])->name('admin.classes.destroy');
    Route::patch('/admin/classes/{class}/assign-teacher', [ClassController::class, 'assignTeacher'])->name('admin.classes.assign-teacher');

    // -----------------------------------------------------------------------
    // Teacher Routes
    // -----------------------------------------------------------------------

    // Teacher Dashboard
    Route::get('/teacher/dashboard', [DashboardController::class, 'teacherDashboard'])->name('teacher.dashboard');

    // Teacher - Students
    Route::get('/teacher/students', [StudentController::class, 'index'])->name('teacher.students');
    Route::get('/teacher/students/create', [StudentController::class, 'create'])->name('teacher.students.create');
    Route::post('/teacher/students', [StudentController::class, 'store'])->name('teacher.students.store');
    Route::get('/teacher/students/{student}', [StudentController::class, 'show'])->name('teacher.students.show');
    Route::get('/teacher/students/{student}/edit', [StudentController::class, 'edit'])->name('teacher.students.edit');
    Route::put('/teacher/students/{student}', [StudentController::class, 'update'])->name('teacher.students.update');
    Route::delete('/teacher/students/{student}', [StudentController::class, 'destroy'])->name('teacher.students.destroy');

    // Teacher - Reading Sessions
    Route::get('/teacher/reading-sessions', [ReadingSessionController::class, 'index'])->name('teacher.reading-sessions');
    Route::get('/teacher/reading-sessions/create', [ReadingSessionController::class, 'create'])->name('teacher.reading-sessions.create');
    Route::post('/teacher/reading-sessions', [ReadingSessionController::class, 'store'])->name('teacher.reading-sessions.store');
    Route::get('/teacher/reading-sessions/{session}', [ReadingSessionController::class, 'show'])->name('teacher.reading-sessions.show');
    Route::delete('/teacher/reading-sessions/{session}', [ReadingSessionController::class, 'destroy'])->name('teacher.reading-sessions.destroy');

    // Teacher - Reports
    Route::get('/teacher/reports', [ReportController::class, 'index'])->name('teacher.reports');
    Route::get('/teacher/reports/create', [ReportController::class, 'create'])->name('teacher.reports.create');
    Route::post('/teacher/reports', [ReportController::class, 'store'])->name('teacher.reports.store');
    Route::get('/teacher/reports/{report}', [ReportController::class, 'show'])->name('teacher.reports.show');
    Route::delete('/teacher/reports/{report}', [ReportController::class, 'destroy'])->name('teacher.reports.destroy');

    // Logout route
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});