<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Lms\LmsAuthController;
use App\Http\Controllers\Lms\ClassroomController;
use App\Http\Controllers\Lms\AssignmentController;
use App\Http\Controllers\Lms\AnnouncementController;
use App\Http\Controllers\Lms\LmsDashboardController;
use App\Http\Controllers\Lms\MarklistController;

// ── Public Website ──────────────────────────────────────────────
Route::get('/', [\App\Http\Controllers\WelcomeController::class, 'index']);
Route::get('/about',      fn() => view('about'));
Route::get('/academics',  fn() => view('academics'));
Route::get('/campus',     fn() => view('campus'));
Route::get('/admissions', fn() => view('admissions'));
Route::get('/clubs',      fn() => view('clubs', ['clubs' => \App\Models\Club::where('status','active')->get()]));
Route::get('/portal',     fn() => view('portal'));

Route::get('/reports/student/{record}/marklist', [App\Http\Controllers\StudentReportController::class, 'download'])
    ->name('student.report.marklist')
    ->middleware('auth');

// ── LMS Auth ────────────────────────────────────────────────────
Route::prefix('lms')->name('lms.')->group(function () {
    Route::get('/login',  [LmsAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [LmsAuthController::class, 'login'])->name('login.post');
    Route::post('/logout',[LmsAuthController::class, 'logout'])->name('logout');

    // Protected LMS routes
    Route::middleware('lms.auth')->group(function () {
        Route::get('/dashboard', [ClassroomController::class, 'index'])->name('dashboard');

        // School News
        Route::get('/news',           [LmsDashboardController::class, 'news'])->name('news');
        Route::get('/news/{news}',    [LmsDashboardController::class, 'newsShow'])->name('news.show');

        // Academic Calendar
        Route::get('/calendar', [LmsDashboardController::class, 'calendar'])->name('calendar');

        // Classroom management
        Route::get('/classrooms/create',   [ClassroomController::class, 'create'])->name('classrooms.create');
        Route::post('/classrooms',          [ClassroomController::class, 'store'])->name('classrooms.store');
        Route::post('/classrooms/join',     [ClassroomController::class, 'join'])->name('classrooms.join');
        Route::delete('/classrooms/{classroom}', [ClassroomController::class, 'destroy'])->name('classrooms.destroy');

        // Classroom views
        Route::get('/classrooms/{classroom}/stream',    [ClassroomController::class, 'stream'])->name('classrooms.stream');
        Route::get('/classrooms/{classroom}/classwork', [ClassroomController::class, 'classwork'])->name('classrooms.classwork');
        Route::get('/classrooms/{classroom}/members',   [ClassroomController::class, 'members'])->name('classrooms.members');
        Route::delete('/classrooms/{classroom}/members/{enrollment}', [ClassroomController::class, 'removeMember'])->name('classrooms.members.remove');

        // Marklist (teacher/admin)
        Route::get('/classrooms/{classroom}/marklist', [MarklistController::class, 'show'])->name('classrooms.marklist');

        // Announcements
        Route::post('/classrooms/{classroom}/announcements',         [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('/classrooms/{classroom}/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

        // Assignments
        Route::get('/classrooms/{classroom}/assignments/create',     [AssignmentController::class, 'create'])->name('assignments.create');
        Route::post('/classrooms/{classroom}/assignments',           [AssignmentController::class, 'store'])->name('assignments.store');
        Route::get('/classrooms/{classroom}/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
        Route::delete('/classrooms/{classroom}/assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
        Route::post('/classrooms/{classroom}/assignments/{assignment}/submit',   [AssignmentController::class, 'submit'])->name('assignments.submit');
        Route::post('/classrooms/{classroom}/assignments/{assignment}/unsubmit', [AssignmentController::class, 'unsubmit'])->name('assignments.unsubmit');
        Route::get('/classrooms/{classroom}/assignments/{assignment}/grade',     [AssignmentController::class, 'grade'])->name('assignments.grade');
        Route::post('/classrooms/{classroom}/assignments/{assignment}/submissions/{submission}/grade', [AssignmentController::class, 'saveGrade'])->name('assignments.saveGrade');
    });
});
