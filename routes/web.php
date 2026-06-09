<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicPortalController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', PublicPortalController::class)->name('home');
Route::get('/cursos', [PublicPortalController::class, 'courses'])->name('public.courses');
Route::get('/comunicados', [PublicPortalController::class, 'announcements'])->name('public.announcements');
Route::get('/noticias', [PublicPortalController::class, 'news'])->name('public.news');
Route::post('/contact', [PublicPortalController::class, 'contact'])->name('contact.submit');

Route::get('/dashboard', DashboardController::class)->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::middleware('role:'.User::ROLE_ADMIN)->group(function () {
            Route::resources([
                'academic-years' => AcademicYearController::class,
                'students' => StudentController::class,
                'teachers' => TeacherController::class,
                'school-classes' => SchoolClassController::class,
                'subjects' => SubjectController::class,
            ], ['except' => ['show']]);
        });

        Route::middleware('role:'.User::ROLE_ADMIN.','.User::ROLE_SECRETARY)->group(function () {
            Route::resources([
                'enrollments' => EnrollmentController::class,
                'payments' => PaymentController::class,
            ], ['except' => ['show']]);

            Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        });
    });
});

require __DIR__.'/auth.php';
