<?php

namespace App\Orchid\Screens;

use App\Models\Auth\User;
use App\Models\Catalog\Lesson;
use App\Models\Catalog\Module;
use App\Models\Catalog\Section;
use App\Models\Catalog\Track;
use App\Models\Commerce\Order;
use App\Models\Commerce\Payment;
use App\Models\Commerce\PromoCode;
use App\Models\Gamification\Achievement;
use App\Models\Gamification\XpEvent;
use App\Models\Learning\CodeTask;
use App\Models\Learning\Enrollment;
use App\Models\Learning\QuizQuestion;
use App\Models\Service\Certificate;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class DashboardScreen extends Screen
{
    public function name(): ?string
    {
        return 'Dashboard';
    }

    public function description(): ?string
    {
        return 'Admin dashboard overview';
    }

    public function query(): iterable
    {
        return [
            'stats' => [
                'users' => User::count(),
                'active_users' => User::where('is_active', true)->count(),
                'sections' => Section::count(),
                'tracks' => Track::count(),
                'published_tracks' => Track::where('is_published', true)->count(),
                'modules' => Module::count(),
                'lessons' => Lesson::count(),
                'code_tasks' => CodeTask::count(),
                'quiz_questions' => QuizQuestion::count(),
                'enrollments' => Enrollment::count(),
                'active_enrollments' => Enrollment::where('status', 'active')->count(),
                'orders' => Order::count(),
                'pending_orders' => Order::where('status', 'pending')->count(),
                'payments' => Payment::count(),
                'successful_payments' => Payment::where('status', 'succeeded')->count(),
                'promo_codes' => PromoCode::count(),
                'achievements' => Achievement::count(),
                'certificates' => Certificate::count(),
                'total_xp_awarded' => XpEvent::sum('xp_amount'),
            ],
            'recent_users' => User::latest()->take(5)->get(),
            'recent_orders' => Order::latest()->take(5)->get(),
            'recent_enrollments' => Enrollment::with(['user', 'track'])->latest()->take(5)->get(),
        ];
    }

    public function commandBar(): iterable
    {
        return [];
    }

    public function layout(): iterable
    {
        // Stats rows using anonymous class extending Rows
        $statsRows = new class extends Rows
        {
            public function fields(): iterable
            {
                return [
                    Input::make('stats.users')
                        ->title('Total Users')
                        ->type('number')
                        ->readonly()
                        ->popover('All registered users'),

                    Input::make('stats.active_users')
                        ->title('Active Users')
                        ->type('number')
                        ->readonly()
                        ->popover('Users with is_active = true'),

                    Input::make('stats.sections')
                        ->title('Sections')
                        ->type('number')
                        ->readonly()
                        ->popover('Creative categories'),

                    Input::make('stats.tracks')
                        ->title('Tracks')
                        ->type('number')
                        ->readonly()
                        ->popover('Learning tracks'),

                    Input::make('stats.published_tracks')
                        ->title('Published Tracks')
                        ->type('number')
                        ->readonly()
                        ->popover('Tracks available to students'),

                    Input::make('stats.modules')
                        ->title('Modules')
                        ->type('number')
                        ->readonly()
                        ->popover('Course modules'),

                    Input::make('stats.lessons')
                        ->title('Lessons')
                        ->type('number')
                        ->readonly()
                        ->popover('All lessons'),

                    Input::make('stats.code_tasks')
                        ->title('Code Tasks')
                        ->type('number')
                        ->readonly()
                        ->popover('Programming exercises'),

                    Input::make('stats.quiz_questions')
                        ->title('Quiz Questions')
                        ->type('number')
                        ->readonly()
                        ->popover('Quiz questions'),

                    Input::make('stats.enrollments')
                        ->title('Total Enrollments')
                        ->type('number')
                        ->readonly()
                        ->popover('All enrollments'),

                    Input::make('stats.active_enrollments')
                        ->title('Active Enrollments')
                        ->type('number')
                        ->readonly()
                        ->popover('Currently active enrollments'),

                    Input::make('stats.orders')
                        ->title('Orders')
                        ->type('number')
                        ->readonly()
                        ->popover('All orders'),

                    Input::make('stats.pending_orders')
                        ->title('Pending Orders')
                        ->type('number')
                        ->readonly()
                        ->popover('Orders awaiting payment'),

                    Input::make('stats.payments')
                        ->title('Payments')
                        ->type('number')
                        ->readonly()
                        ->popover('All payments'),

                    Input::make('stats.successful_payments')
                        ->title('Successful Payments')
                        ->type('number')
                        ->readonly()
                        ->popover('Completed payments'),

                    Input::make('stats.promo_codes')
                        ->title('Promo Codes')
                        ->type('number')
                        ->readonly()
                        ->popover('Active promo codes'),

                    Input::make('stats.achievements')
                        ->title('Achievements')
                        ->type('number')
                        ->readonly()
                        ->popover('Available achievements'),

                    Input::make('stats.certificates')
                        ->title('Certificates')
                        ->type('number')
                        ->readonly()
                        ->popover('Issued certificates'),

                    Input::make('stats.total_xp_awarded')
                        ->title('Total XP Awarded')
                        ->type('number')
                        ->readonly()
                        ->popover('Sum of all XP events'),
                ];
            }
        };

        // Recent Users Table
        $recentUsersTable = new class('recent_users') extends Table
        {
            protected $target = 'recent_users';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID'),
                    TD::make('name', 'Name'),
                    TD::make('email', 'Email'),
                    TD::make('created_at', 'Registered')
                        ->render(fn ($user) => $user->created_at?->diffForHumans()),
                ];
            }
        };
        $recentUsersTable->title('Recent Users');

        // Recent Orders Table
        $recentOrdersTable = new class('recent_orders') extends Table
        {
            protected $target = 'recent_orders';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID'),
                    TD::make('number', 'Order #'),
                    TD::make('user.email', 'User')
                        ->render(fn ($order) => $order->user?->email ?? 'N/A'),
                    TD::make('total_minor', 'Total')
                        ->render(fn ($order) => number_format($order->total_minor / 100, 2).' '.($order->currency ?? 'RUB')),
                    TD::make('status', 'Status')
                        ->render(fn ($order) => '<span class="badge badge-'.match ($order->status) {
                            'pending' => 'warning',
                            'paid' => 'success',
                            'cancelled' => 'danger',
                            'refunded' => 'info',
                            default => 'secondary',
                        }.'">'.ucfirst($order->status).'</span>'),
                    TD::make('created_at', 'Created')
                        ->render(fn ($order) => $order->created_at?->diffForHumans()),
                ];
            }
        };
        $recentOrdersTable->title('Recent Orders');

        // Recent Enrollments Table
        $recentEnrollmentsTable = new class('recent_enrollments') extends Table
        {
            protected $target = 'recent_enrollments';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID'),
                    TD::make('user.name', 'Student')
                        ->render(fn ($enrollment) => $enrollment->user?->name ?? 'N/A'),
                    TD::make('track.title', 'Track')
                        ->render(fn ($enrollment) => $enrollment->track?->title ?? 'N/A'),
                    TD::make('status', 'Status')
                        ->render(fn ($enrollment) => '<span class="badge badge-'.match ($enrollment->status) {
                            'active' => 'success',
                            'completed' => 'primary',
                            'expired' => 'warning',
                            'cancelled' => 'danger',
                            'refunded' => 'info',
                            default => 'secondary',
                        }.'">'.ucfirst($enrollment->status).'</span>'),
                    TD::make('created_at', 'Enrolled')
                        ->render(fn ($enrollment) => $enrollment->created_at?->diffForHumans()),
                ];
            }
        };
        $recentEnrollmentsTable->title('Recent Enrollments');

        return [
            $statsRows,
            $recentUsersTable,
            $recentOrdersTable,
            $recentEnrollmentsTable,
        ];
    }
}
