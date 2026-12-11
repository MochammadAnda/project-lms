<?php

use App\Http\Controllers\Admin\AssignmentController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\LearningClassController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\MeetingController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\AssignmentAttachmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaterialDownloadController;
use App\Http\Controllers\Student\AssignmentController as StudentAssignmentController;
use App\Http\Controllers\Student\ClassController as StudentClassController;
use App\Http\Controllers\Student\MaterialController as StudentMaterialController;
use App\Http\Controllers\Student\MeetingController as StudentMeetingController;
use App\Http\Controllers\Student\ProgressController as StudentProgressController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? to_route('dashboard') : to_route('login'))->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('materials/{material}/download', MaterialDownloadController::class)->name('materials.download');
    Route::get('assignments/{assignment}/attachment', AssignmentAttachmentController::class)->name('assignments.attachment');

    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('students', StudentController::class);
        Route::post('students/{student}/toggle-account', [StudentController::class, 'toggleAccount'])
            ->name('students.toggle-account');
        Route::post('students/{student}/create-account', [StudentController::class, 'createAccount'])
            ->name('students.create-account');
        Route::post('students/{student}/reset-password', [StudentController::class, 'resetPassword'])
            ->name('students.reset-password');

        Route::resource('subjects', SubjectController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('programs', ProgramController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::resource('classes', LearningClassController::class)
            ->parameters(['classes' => 'learningClass'])
            ->except(['create', 'edit']);
        Route::post('classes/{learningClass}/students', [LearningClassController::class, 'attachStudent'])
            ->name('classes.students.attach');
        Route::delete('classes/{learningClass}/students/{student}', [LearningClassController::class, 'detachStudent'])
            ->name('classes.students.detach');

        Route::post('meetings/batch', [MeetingController::class, 'storeBatch'])->name('meetings.batch');
        Route::resource('meetings', MeetingController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('attendances', [AttendanceController::class, 'index'])->name('attendances.index');
        Route::get('attendances/{meeting}', [AttendanceController::class, 'show'])->name('attendances.show');
        Route::post('attendances/{meeting}', [AttendanceController::class, 'store'])->name('attendances.store');

        Route::get('materials', [MaterialController::class, 'index'])->name('materials.index');
        Route::post('materials', [MaterialController::class, 'store'])->name('materials.store');
        Route::post('materials/chapters', [MaterialController::class, 'storeChapter'])->name('materials.chapters.store');
        Route::post('materials/{material}/toggle-publish', [MaterialController::class, 'togglePublish'])->name('materials.toggle-publish');
        Route::delete('materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');

        Route::resource('assignments', AssignmentController::class)->only(['index', 'store', 'show', 'destroy']);
        Route::post('submissions/{submission}/grade', [AssignmentController::class, 'grade'])->name('submissions.grade');
        Route::get('submissions/{submission}/download', [AssignmentController::class, 'downloadSubmission'])->name('submissions.download');
    });

    Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
        Route::get('classes', [StudentClassController::class, 'index'])->name('classes.index');
        Route::get('classes/{learningClass}', [StudentClassController::class, 'show'])->name('classes.show');
        Route::get('meetings', [StudentMeetingController::class, 'index'])->name('meetings.index');
        Route::get('materials', [StudentMaterialController::class, 'index'])->name('materials.index');
        Route::get('assignments', [StudentAssignmentController::class, 'index'])->name('assignments.index');
        Route::get('assignments/{assignment}', [StudentAssignmentController::class, 'show'])->name('assignments.show');
        Route::post('assignments/{assignment}/submit', [StudentAssignmentController::class, 'submit'])->name('assignments.submit');
        Route::get('progress', [StudentProgressController::class, 'index'])->name('progress.index');
    });
});

require __DIR__.'/settings.php';
