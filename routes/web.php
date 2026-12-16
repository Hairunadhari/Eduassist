<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Student
    Route::middleware('role:student')->group(function () {
        Route::get('/applications/create', [ApplicationController::class, 'create'])
            ->name('applications.create');

        Route::post('/applications', [ApplicationController::class, 'store'])
            ->name('applications.store');
            Route::get(
    '/applications/{application}/edit',
    [ApplicationController::class, 'edit']
)->name('applications.edit');

Route::put(
    '/applications/{application}',
    [ApplicationController::class, 'update']
)->name('applications.update');
    });

    // Shared
    Route::middleware('role:student,operator,assessor')->group(function () {
        Route::get('/applications', [ApplicationController::class, 'index'])
            ->name('applications.index');

        Route::get('/applications/{application}', [ApplicationController::class, 'show'])
            ->name('applications.show');

        Route::get('/applications/{application}/document', [ApplicationController::class, 'document'])
            ->name('applications.document');
    });

    // Operator
    Route::middleware('role:operator')->group(function () {
        Route::patch('/applications/{application}/verify', [VerificationController::class, 'verify'])
            ->name('applications.verify');

        Route::patch('/applications/{application}/revision', [VerificationController::class, 'revision'])
            ->name('applications.revision');
    });

    // Assessment
    Route::middleware('role:operator,assessor')->group(function () {
        Route::get('/assessments', [AssessmentController::class, 'index'])
            ->name('assessments.index');
    });

    // Assessor
    Route::middleware('role:assessor')->group(function () {
        Route::patch('/applications/{application}/recommend', [AssessmentController::class, 'recommend'])
            ->name('applications.recommend');

        Route::get('/surveys', [SurveyController::class, 'index'])
            ->name('surveys.index');

        Route::get('/surveys/{application}/create', [SurveyController::class, 'create'])
            ->name('surveys.create');

        Route::post('/surveys/{application}', [SurveyController::class, 'store'])
            ->name('surveys.store');
    });
});

require __DIR__.'/auth.php';