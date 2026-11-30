<?php

namespace App\Providers;

use App\Models\Auth\User;
use App\Models\Catalog\Module;
use App\Models\Catalog\Section;
use App\Models\Catalog\Track;
use App\Models\Commerce\Order;
use App\Models\Commerce\Payment;
use App\Models\Commerce\PromoCode;
use App\Models\Gamification\Achievement;
use App\Models\Learning\CodeTask;
use App\Models\Learning\Enrollment;
use App\Models\Learning\Lesson;
use App\Models\Learning\QuizQuestion;
use App\Models\Learning\Submission;
use App\Models\Service\Certificate;
use App\Policies\AchievementPolicy;
use App\Policies\CertificatePolicy;
use App\Policies\CodeTaskPolicy;
use App\Policies\EnrollmentPolicy;
use App\Policies\LessonPolicy;
use App\Policies\ModulePolicy;
use App\Policies\OrderPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\PromoCodePolicy;
use App\Policies\QuizQuestionPolicy;
use App\Policies\SectionPolicy;
use App\Policies\SubmissionPolicy;
use App\Policies\TrackPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerPolicies();
    }

    protected function registerPolicies(): void
    {
        Gate::policy(Section::class, SectionPolicy::class);
        Gate::policy(Track::class, TrackPolicy::class);
        Gate::policy(Module::class, ModulePolicy::class);
        Gate::policy(Lesson::class, LessonPolicy::class);
        Gate::policy(QuizQuestion::class, QuizQuestionPolicy::class);
        Gate::policy(CodeTask::class, CodeTaskPolicy::class);
        Gate::policy(Enrollment::class, EnrollmentPolicy::class);
        Gate::policy(Submission::class, SubmissionPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Payment::class, PaymentPolicy::class);
        Gate::policy(PromoCode::class, PromoCodePolicy::class);
        Gate::policy(Certificate::class, CertificatePolicy::class);
        Gate::policy(Achievement::class, AchievementPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
