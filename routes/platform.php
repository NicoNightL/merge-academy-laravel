<?php

use App\Orchid\Screens\DashboardScreen;
use App\Orchid\Screens\SectionScreen;
use App\Orchid\Screens\SectionCreateScreen;
use App\Orchid\Screens\SectionEditScreen;
use App\Orchid\Screens\TrackScreen;
use App\Orchid\Screens\TrackCreateScreen;
use App\Orchid\Screens\TrackEditScreen;
use App\Orchid\Screens\ModuleScreen;
use App\Orchid\Screens\ModuleCreateScreen;
use App\Orchid\Screens\ModuleEditScreen;
use App\Orchid\Screens\LessonScreen;
use App\Orchid\Screens\LessonCreateScreen;
use App\Orchid\Screens\LessonEditScreen;
use App\Orchid\Screens\QuizQuestionScreen;
use App\Orchid\Screens\QuizQuestionCreateScreen;
use App\Orchid\Screens\QuizQuestionEditScreen;
use App\Orchid\Screens\CodeTaskScreen;
use App\Orchid\Screens\CodeTaskCreateScreen;
use App\Orchid\Screens\CodeTaskEditScreen;
use App\Orchid\Screens\EnrollmentScreen;
use App\Orchid\Screens\SubmissionScreen;
use App\Orchid\Screens\OrderScreen;
use App\Orchid\Screens\PaymentScreen;
use App\Orchid\Screens\PromoCodeScreen;
use App\Orchid\Screens\PromoCodeCreateScreen;
use App\Orchid\Screens\PromoCodeEditScreen;
use App\Orchid\Screens\CertificateScreen;
use App\Orchid\Screens\AchievementScreen;
use App\Orchid\Screens\AchievementCreateScreen;
use App\Orchid\Screens\AchievementEditScreen;
use App\Orchid\Screens\UserScreen;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Columns;
use Orchid\Screen\Layouts\Legend;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Fields\Color;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\TD;

// Protected admin routes (auth middleware applied via config/platform.php middleware)
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::screen('/', DashboardScreen::class)->name('platform.main');

    // Sections
    Route::screen('sections', SectionScreen::class)->name('platform.sections');
    Route::screen('sections/create', SectionCreateScreen::class)->name('platform.section.create');
    Route::screen('sections/{section}/edit', SectionEditScreen::class)->name('platform.section.edit');

    // Tracks
    Route::screen('tracks', TrackScreen::class)->name('platform.tracks');
    Route::screen('tracks/create', TrackCreateScreen::class)->name('platform.track.create');
    Route::screen('tracks/{track}/edit', TrackEditScreen::class)->name('platform.track.edit');

    // Modules
    Route::screen('modules', ModuleScreen::class)->name('platform.modules');
    Route::screen('modules/create', ModuleCreateScreen::class)->name('platform.module.create');
    Route::screen('modules/{module}/edit', ModuleEditScreen::class)->name('platform.module.edit');

    // Lessons
    Route::screen('lessons', LessonScreen::class)->name('platform.lessons');
    Route::screen('lessons/create', LessonCreateScreen::class)->name('platform.lesson.create');
    Route::screen('lessons/{lesson}/edit', LessonEditScreen::class)->name('platform.lesson.edit');

    // Quiz Questions
    Route::screen('quiz-questions', QuizQuestionScreen::class)->name('platform.quiz-questions');
    Route::screen('quiz-questions/create', QuizQuestionCreateScreen::class)->name('platform.quiz-question.create');
    Route::screen('quiz-questions/{question}/edit', QuizQuestionEditScreen::class)->name('platform.quiz-question.edit');

    // Code Tasks
    Route::screen('code-tasks', CodeTaskScreen::class)->name('platform.code-tasks');
    Route::screen('code-tasks/create', CodeTaskCreateScreen::class)->name('platform.code-task.create');
    Route::screen('code-tasks/{codeTask}/edit', CodeTaskEditScreen::class)->name('platform.code-task.edit');

    // Enrollments
    Route::screen('enrollments', EnrollmentScreen::class)->name('platform.enrollments');

    // Submissions
    Route::screen('submissions', SubmissionScreen::class)->name('platform.submissions');

    // Orders
    Route::screen('orders', OrderScreen::class)->name('platform.orders');

    // Payments
    Route::screen('payments', PaymentScreen::class)->name('platform.payments');

    // Promo Codes
    Route::screen('promo-codes', PromoCodeScreen::class)->name('platform.promo-codes');
    Route::screen('promo-codes/create', PromoCodeCreateScreen::class)->name('platform.promo-code.create');
    Route::screen('promo-codes/{promoCode}/edit', PromoCodeEditScreen::class)->name('platform.promo-code.edit');

    // Certificates
    Route::screen('certificates', CertificateScreen::class)->name('platform.certificates');

    // Achievements
    Route::screen('achievements', AchievementScreen::class)->name('platform.achievements');
    Route::screen('achievements/create', AchievementCreateScreen::class)->name('platform.achievement.create');
    Route::screen('achievements/{achievement}/edit', AchievementEditScreen::class)->name('platform.achievement.edit');

    // Users
    Route::screen('users', UserScreen::class)->name('platform.users');
});
