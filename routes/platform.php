<?php

use App\Orchid\Screens\Achievement\AchievementCreateScreen;
use App\Orchid\Screens\Achievement\AchievementEditScreen;
use App\Orchid\Screens\Achievement\AchievementListScreen;
use App\Orchid\Screens\Certificate\CertificateListScreen;
use App\Orchid\Screens\CodeTask\CodeTaskCreateScreen;
use App\Orchid\Screens\CodeTask\CodeTaskEditScreen;
use App\Orchid\Screens\CodeTask\CodeTaskListScreen;
use App\Orchid\Screens\DashboardScreen;
use App\Orchid\Screens\Enrollment\EnrollmentListScreen;
use App\Orchid\Screens\Lesson\LessonCreateScreen;
use App\Orchid\Screens\Lesson\LessonEditScreen;
use App\Orchid\Screens\Lesson\LessonListScreen;
use App\Orchid\Screens\Module\ModuleCreateScreen;
use App\Orchid\Screens\Module\ModuleEditScreen;
use App\Orchid\Screens\Module\ModuleListScreen;
use App\Orchid\Screens\Order\OrderListScreen;
use App\Orchid\Screens\Payment\PaymentListScreen;
use App\Orchid\Screens\PromoCode\PromoCodeCreateScreen;
use App\Orchid\Screens\PromoCode\PromoCodeEditScreen;
use App\Orchid\Screens\PromoCode\PromoCodeListScreen;
use App\Orchid\Screens\QuizQuestion\QuizQuestionCreateScreen;
use App\Orchid\Screens\QuizQuestion\QuizQuestionEditScreen;
use App\Orchid\Screens\QuizQuestion\QuizQuestionListScreen;
use App\Orchid\Screens\Section\SectionCreateScreen;
use App\Orchid\Screens\Section\SectionEditScreen;
use App\Orchid\Screens\Section\SectionListScreen;
use App\Orchid\Screens\SubmissionScreen;
use App\Orchid\Screens\Track\TrackCreateScreen;
use App\Orchid\Screens\Track\TrackEditScreen;
use App\Orchid\Screens\Track\TrackListScreen;
use App\Orchid\Screens\User\UserListScreen;

// Protected admin routes (auth middleware applied via config/platform.php middleware)
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::screen('/', DashboardScreen::class)->name('platform.main');

    // Sections
    Route::screen('sections', SectionListScreen::class)->name('platform.sections');
    Route::screen('sections/create', SectionCreateScreen::class)->name('platform.section.create');
    Route::screen('sections/{section}/edit', SectionEditScreen::class)->name('platform.section.edit');

    // Tracks
    Route::screen('tracks', TrackListScreen::class)->name('platform.tracks');
    Route::screen('tracks/create', TrackCreateScreen::class)->name('platform.track.create');
    Route::screen('tracks/{track}/edit', TrackEditScreen::class)->name('platform.track.edit');

    // Modules
    Route::screen('modules', ModuleListScreen::class)->name('platform.modules');
    Route::screen('modules/create', ModuleCreateScreen::class)->name('platform.module.create');
    Route::screen('modules/{module}/edit', ModuleEditScreen::class)->name('platform.module.edit');

    // Lessons
    Route::screen('lessons', LessonListScreen::class)->name('platform.lessons');
    Route::screen('lessons/create', LessonCreateScreen::class)->name('platform.lesson.create');
    Route::screen('lessons/{lesson}/edit', LessonEditScreen::class)->name('platform.lesson.edit');

    // Quiz Questions
    Route::screen('quiz-questions', QuizQuestionListScreen::class)->name('platform.quiz-questions');
    Route::screen('quiz-questions/create', QuizQuestionCreateScreen::class)->name('platform.quiz-question.create');
    Route::screen('quiz-questions/{question}/edit', QuizQuestionEditScreen::class)->name('platform.quiz-question.edit');

    // Code Tasks
    Route::screen('code-tasks', CodeTaskListScreen::class)->name('platform.code-tasks');
    Route::screen('code-tasks/create', CodeTaskCreateScreen::class)->name('platform.code-task.create');
    Route::screen('code-tasks/{codeTask}/edit', CodeTaskEditScreen::class)->name('platform.code-task.edit');

    // Enrollments
    Route::screen('enrollments', EnrollmentListScreen::class)->name('platform.enrollments');

    // Submissions
    Route::screen('submissions', SubmissionScreen::class)->name('platform.submissions');

    // Orders
    Route::screen('orders', OrderListScreen::class)->name('platform.orders');

    // Payments
    Route::screen('payments', PaymentListScreen::class)->name('platform.payments');

    // Promo Codes
    Route::screen('promo-codes', PromoCodeListScreen::class)->name('platform.promo-codes');
    Route::screen('promo-codes/create', PromoCodeCreateScreen::class)->name('platform.promo-code.create');
    Route::screen('promo-codes/{promoCode}/edit', PromoCodeEditScreen::class)->name('platform.promo-code.edit');

    // Certificates
    Route::screen('certificates', CertificateListScreen::class)->name('platform.certificates');

    // Achievements
    Route::screen('achievements', AchievementListScreen::class)->name('platform.achievements');
    Route::screen('achievements/create', AchievementCreateScreen::class)->name('platform.achievement.create');
    Route::screen('achievements/{achievement}/edit', AchievementEditScreen::class)->name('platform.achievement.edit');

    // Users
    Route::screen('users', UserListScreen::class)->name('platform.users');
});
