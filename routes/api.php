<?php

use App\Http\Controllers\Api\V1\AchievementController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CertificateController;
use App\Http\Controllers\Api\V1\CodeTaskController;
use App\Http\Controllers\Api\V1\EnrollmentController;
use App\Http\Controllers\Api\V1\LessonController;
use App\Http\Controllers\Api\V1\ModuleController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\PromoCodeController;
use App\Http\Controllers\Api\V1\QuizQuestionController;
use App\Http\Controllers\Api\V1\SectionController;
use App\Http\Controllers\Api\V1\SubmissionController;
use App\Http\Controllers\Api\V1\TrackController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public routes
    Route::get('sections', [SectionController::class, 'index']);
    Route::get('sections/{section}', [SectionController::class, 'show']);

    Route::get('tracks', [TrackController::class, 'index']);
    Route::get('tracks/{track}', [TrackController::class, 'show']);

    Route::get('tracks/{trackId}/modules', [ModuleController::class, 'index']);
    Route::get('modules/{module}', [ModuleController::class, 'show']);

    Route::get('modules/{moduleId}/lessons', [LessonController::class, 'index']);
    Route::get('lessons/{lesson}', [LessonController::class, 'show']);

    Route::get('lessons/{lessonId}/quiz-questions', [QuizQuestionController::class, 'index']);
    Route::get('quiz-questions/{question}', [QuizQuestionController::class, 'show']);

    Route::get('code-tasks', [CodeTaskController::class, 'index']);
    Route::get('code-tasks/{codeTask}', [CodeTaskController::class, 'show']);

    Route::get('certificates/verify', [CertificateController::class, 'verify']);
    Route::get('achievements', [AchievementController::class, 'index']);
    Route::get('achievements/{achievement}', [AchievementController::class, 'show']);
    Route::get('users/{userId}/achievements', [AchievementController::class, 'userAchievements']);

    // Authentication routes (public)
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::get('auth/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
    Route::post('auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

    // Promo code validation (public)
    Route::post('promo-codes/validate', [PromoCodeController::class, 'validate']);

    // Authenticated routes
    Route::middleware('auth:sanctum')->group(function () {
        // User profile
        Route::get('me', [UserController::class, 'me']);

        // Sections (admin)
        Route::middleware('can:sections.create')->post('sections', [SectionController::class, 'store']);
        Route::middleware('can:sections.edit')->put('sections/{section}', [SectionController::class, 'update']);
        Route::middleware('can:sections.delete')->delete('sections/{section}', [SectionController::class, 'destroy']);
        Route::middleware('can:sections.reorder')->post('sections/reorder', [SectionController::class, 'reorder']);

        // Tracks (admin)
        Route::middleware('can:tracks.create')->post('tracks', [TrackController::class, 'store']);
        Route::middleware('can:tracks.edit')->put('tracks/{track}', [TrackController::class, 'update']);
        Route::middleware('can:tracks.delete')->delete('tracks/{track}', [TrackController::class, 'destroy']);
        Route::middleware('can:tracks.publish')->post('tracks/{track}/publish', [TrackController::class, 'publish']);
        Route::middleware('can:tracks.reorder')->post('tracks/reorder', [TrackController::class, 'reorder']);

        // Modules (admin)
        Route::middleware('can:modules.create')->post('tracks/{trackId}/modules', [ModuleController::class, 'store']);
        Route::middleware('can:modules.edit')->put('modules/{module}', [ModuleController::class, 'update']);
        Route::middleware('can:modules.delete')->delete('modules/{module}', [ModuleController::class, 'destroy']);
        Route::middleware('can:modules.reorder')->post('tracks/{trackId}/modules/reorder', [ModuleController::class, 'reorder']);

        // Lessons (admin)
        Route::middleware('can:lessons.create')->post('modules/{moduleId}/lessons', [LessonController::class, 'store']);
        Route::middleware('can:lessons.edit')->put('lessons/{lesson}', [LessonController::class, 'update']);
        Route::middleware('can:lessons.delete')->delete('lessons/{lesson}', [LessonController::class, 'destroy']);
        Route::middleware('can:lessons.reorder')->post('modules/{moduleId}/lessons/reorder', [LessonController::class, 'reorder']);

        // Quiz Questions (admin)
        Route::middleware('can:quiz-questions.create')->post('lessons/{lessonId}/quiz-questions', [QuizQuestionController::class, 'store']);
        Route::middleware('can:quiz-questions.edit')->put('quiz-questions/{question}', [QuizQuestionController::class, 'update']);
        Route::middleware('can:quiz-questions.delete')->delete('quiz-questions/{question}', [QuizQuestionController::class, 'destroy']);

        // Code Tasks (admin)
        Route::middleware('can:code-tasks.create')->post('code-tasks', [CodeTaskController::class, 'store']);
        Route::middleware('can:code-tasks.edit')->put('code-tasks/{codeTask}', [CodeTaskController::class, 'update']);
        Route::middleware('can:code-tasks.delete')->delete('code-tasks/{codeTask}', [CodeTaskController::class, 'destroy']);
        Route::post('code-tasks/{codeTask}/run', [CodeTaskController::class, 'run']);

        // Enrollments
        Route::get('enrollments', [EnrollmentController::class, 'index']);
        Route::post('enrollments', [EnrollmentController::class, 'store']);
        Route::get('enrollments/{enrollment}', [EnrollmentController::class, 'show']);
        Route::put('enrollments/{enrollment}', [EnrollmentController::class, 'update']);
        Route::post('enrollments/{enrollment}/cancel', [EnrollmentController::class, 'cancel']);
        Route::get('enrollments/{enrollment}/progress', [EnrollmentController::class, 'progress']);

        // Submissions
        Route::get('submissions', [SubmissionController::class, 'index']);
        Route::post('submissions', [SubmissionController::class, 'store']);
        Route::get('submissions/{submission}', [SubmissionController::class, 'show']);

        // Orders
        Route::get('orders', [OrderController::class, 'index']);
        Route::post('orders', [OrderController::class, 'store']);
        Route::get('orders/{order}', [OrderController::class, 'show']);
        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel']);

        // Payments
        Route::get('payments', [PaymentController::class, 'index']);
        Route::post('payments', [PaymentController::class, 'store']);
        Route::get('payments/{payment}', [PaymentController::class, 'show']);

        // Promo Codes (admin)
        Route::middleware('can:view promo codes')->get('promo-codes', [PromoCodeController::class, 'index']);
        Route::middleware('can:create promo codes')->post('promo-codes', [PromoCodeController::class, 'store']);
        Route::get('promo-codes/{promoCode}', [PromoCodeController::class, 'show']);
        Route::middleware('can:edit promo codes')->put('promo-codes/{promoCode}', [PromoCodeController::class, 'update']);
        Route::middleware('can:delete promo codes')->delete('promo-codes/{promoCode}', [PromoCodeController::class, 'destroy']);

        // Certificates
        Route::get('certificates', [CertificateController::class, 'index']);
        Route::get('certificates/{certificate}', [CertificateController::class, 'show']);

        // Users (admin)
        Route::middleware('can:view users')->get('users', [UserController::class, 'index']);
        Route::middleware('can:view users')->get('users/{user}', [UserController::class, 'show']);
        Route::middleware('can:edit users')->put('users/{user}', [UserController::class, 'update']);
        Route::middleware('can:delete users')->delete('users/{user}', [UserController::class, 'destroy']);
    });
});
