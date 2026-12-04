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
use Orchid\Screen\Layouts\Card;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\DateTimer;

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
            // Statistics
            'stats' => [
                'users' => [
                    'total' => User::count(),
                    'active' => User::where('is_active', true)->count(),
                    'new_today' => User::whereDate('created_at', today())->count(),
                    'new_week' => User::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                ],
                'content' => [
                    'sections' => Section::count(),
                    'tracks' => Track::count(),
                    'published_tracks' => Track::where('is_published', true)->count(),
                    'modules' => Module::count(),
                    'lessons' => Lesson::count(),
                    'code_tasks' => CodeTask::count(),
                    'quiz_questions' => QuizQuestion::count(),
                ],
                'learning' => [
                    'enrollments' => Enrollment::count(),
                    'active_enrollments' => Enrollment::where('status', 'active')->count(),
                    'completed_enrollments' => Enrollment::where('status', 'completed')->count(),
                ],
                'commerce' => [
                    'orders' => Order::count(),
                    'pending_orders' => Order::where('status', 'pending')->count(),
                    'payments' => Payment::count(),
                    'successful_payments' => Payment::where('status', 'succeeded')->count(),
                    'total_revenue' => Payment::where('status', 'succeeded')->sum('amount_minor') / 100,
                    'promo_codes' => PromoCode::count(),
                ],
                'gamification' => [
                    'achievements' => Achievement::count(),
                    'certificates' => Certificate::count(),
                    'total_xp_awarded' => XpEvent::sum('xp_amount'),
                ],
            ],
            // Recent activity
            'recent_users' => User::with('roles')->latest()->take(8)->get(),
            'recent_orders' => Order::with('user')->latest()->take(8)->get(),
            'recent_enrollments' => Enrollment::with(['user', 'track'])->latest()->take(8)->get(),
            // Charts data
            'users_chart' => User::selectRaw('DATE(created_at) as date, count(*) as count')
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->keyBy('date'),
            'orders_chart' => Order::selectRaw('DATE(created_at) as date, count(*) as count')
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->keyBy('date'),
            'revenue_chart' => Payment::where('status', 'succeeded')
                ->where('created_at', '>=', now()->subDays(30))
                ->selectRaw('DATE(created_at) as date, sum(amount_minor)/100 as total')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->keyBy('date'),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Create Track')
                ->route('platform.track.create')
                ->icon('plus')
                ->class('btn btn-primary'),

            Link::make('Create Section')
                ->route('platform.section.create')
                ->icon('folder-plus')
                ->class('btn btn-outline-secondary ms-2'),

            Link::make('Create User')
                ->route('platform.user.create')
                ->icon('person-plus')
                ->class('btn btn-outline-secondary ms-2'),
        ];
    }

    public function layout(): iterable
    {
        // ===== STAT CARDS ROW =====
        $statCards = new class extends Rows
        {
            public function fields(): iterable
            {
                return [
                    // Users Stats
                    Input::make('stats.users.total')
                        ->title('Total Users')
                        ->type('number')
                        ->readonly()
                        ->popover('All registered users')
                        ->class('stat-card'),

                    Input::make('stats.users.active')
                        ->title('Active Users')
                        ->type('number')
                        ->readonly()
                        ->popover('Users with is_active = true')
                        ->class('stat-card'),

                    Input::make('stats.users.new_today')
                        ->title('New Today')
                        ->type('number')
                        ->readonly()
                        ->popover('Users registered today')
                        ->class('stat-card text-success'),

                    Input::make('stats.users.new_week')
                        ->title('New This Week')
                        ->type('number')
                        ->readonly()
                        ->popover('Users registered this week')
                        ->class('stat-card text-info'),

                    // Content Stats
                    Input::make('stats.content.sections')
                        ->title('Sections')
                        ->type('number')
                        ->readonly()
                        ->popover('Creative categories')
                        ->class('stat-card'),

                    Input::make('stats.content.tracks')
                        ->title('Total Tracks')
                        ->type('number')
                        ->readonly()
                        ->popover('All learning tracks')
                        ->class('stat-card'),

                    Input::make('stats.content.published_tracks')
                        ->title('Published Tracks')
                        ->type('number')
                        ->readonly()
                        ->popover('Tracks available to students')
                        ->class('stat-card text-success'),

                    Input::make('stats.content.lessons')
                        ->title('Lessons')
                        ->type('number')
                        ->readonly()
                        ->popover('All lessons')
                        ->class('stat-card'),

                    // Learning Stats
                    Input::make('stats.learning.enrollments')
                        ->title('Total Enrollments')
                        ->type('number')
                        ->readonly()
                        ->popover('All enrollments')
                        ->class('stat-card'),

                    Input::make('stats.learning.active_enrollments')
                        ->title('Active Enrollments')
                        ->type('number')
                        ->readonly()
                        ->popover('Currently active enrollments')
                        ->class('stat-card text-primary'),

                    Input::make('stats.learning.completed_enrollments')
                        ->title('Completed')
                        ->type('number')
                        ->readonly()
                        ->popover('Completed enrollments')
                        ->class('stat-card text-success'),

                    // Commerce Stats
                    Input::make('stats.commerce.orders')
                        ->title('Orders')
                        ->type('number')
                        ->readonly()
                        ->popover('All orders')
                        ->class('stat-card'),

                    Input::make('stats.commerce.pending_orders')
                        ->title('Pending Orders')
                        ->type('number')
                        ->readonly()
                        ->popover('Orders awaiting payment')
                        ->class('stat-card text-warning'),

                    Input::make('stats.commerce.total_revenue')
                        ->title('Revenue')
                        ->type('number')
                        ->readonly()
                        ->popover('Total revenue from successful payments')
                        ->class('stat-card text-success')
                        ->prefix('RUB '),

                    Input::make('stats.commerce.promo_codes')
                        ->title('Promo Codes')
                        ->type('number')
                        ->readonly()
                        ->popover('Active promo codes')
                        ->class('stat-card'),

                    // Gamification Stats
                    Input::make('stats.gamification.achievements')
                        ->title('Achievements')
                        ->type('number')
                        ->readonly()
                        ->popover('Available achievements')
                        ->class('stat-card'),

                    Input::make('stats.gamification.certificates')
                        ->title('Certificates')
                        ->type('number')
                        ->readonly()
                        ->popover('Issued certificates')
                        ->class('stat-card'),

                    Input::make('stats.gamification.total_xp_awarded')
                        ->title('Total XP Awarded')
                        ->type('number')
                        ->readonly()
                        ->popover('Sum of all XP events')
                        ->class('stat-card text-primary'),
                ];
            }
        };

        // ===== RECENT USERS TABLE =====
        $recentUsersTable = new class('recent_users') extends Table
        {
            protected $target = 'recent_users';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->width('50px')->sort(),
                    TD::make('avatar', 'Avatar')->width('50px')->render(function (User $user) {
                        if ($user->avatar_url) {
                            return '<img src="'.$user->avatar_url.'" class="rounded-circle" width="32" height="32" alt="Avatar">';
                        }
                        return '<div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:12px;font-weight:600;">'.strtoupper($user->avatar_initials).'</div>';
                    }),
                    TD::make('name', 'Name')->sort(),
                    TD::make('email', 'Email')->sort(),
                    TD::make('roles', 'Roles')->render(function (User $user) {
                        return $user->roles->pluck('name')->map(function ($role) {
                            $colors = [
                                'super-admin' => 'dark', 'admin' => 'danger', 'instructor' => 'info',
                                'moderator' => 'warning', 'student' => 'success',
                            ];
                            $color = $colors[$role] ?? 'secondary';
                            return '<span class="badge badge-'.$color.' me-1">'.ucfirst(str_replace('-', ' ', $role)).'</span>';
                        })->implode(' ') ?: '<span class="badge badge-secondary">No Role</span>';
                    }),
                    TD::make('is_active', 'Status')->width('80px')->render(function (User $user) {
                        return $user->is_active
                            ? '<span class="badge badge-success">Active</span>'
                            : '<span class="badge badge-secondary">Inactive</span>';
                    }),
                    TD::make('created_at', 'Registered')->width('130px')->sort()->render(function (User $user) {
                        return $user->created_at?->diffForHumans();
                    }),
                    TD::make('actions', 'Actions')->width('120px')->render(function (User $user) {
                        return Link::make('View')
                            ->route('platform.user.view', $user->id)
                            ->icon('eye')
                            ->class('btn btn-sm btn-outline-primary me-1')
                            ->toHtml().
                        Link::make('Edit')
                            ->route('platform.user.edit', $user->id)
                            ->icon('pencil')
                            ->class('btn btn-sm btn-outline-secondary me-1')
                            ->toHtml();
                    }),
                ];
            }
        };
        $recentUsersTable->title('Recent Users');

        // ===== RECENT ORDERS TABLE =====
        $recentOrdersTable = new class('recent_orders') extends Table
        {
            protected $target = 'recent_orders';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->width('50px')->sort(),
                    TD::make('number', 'Order #')->sort(),
                    TD::make('user', 'Customer')->render(function ($order) {
                        $user = $order->user;
                        if (!$user) return 'N/A';
                        $avatar = $user->avatar_url
                            ? '<img src="'.$user->avatar_url.'" class="rounded-circle me-2" width="24" height="24">'
                            : '<div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center me-2" style="width:24px;height:24px;font-size:10px;font-weight:600;">'.strtoupper($user->avatar_initials).'</div>';
                        return $avatar . '<span>'.$user->name.'</span><br><small class="text-muted">'.$user->email.'</small>';
                    }),
                    TD::make('total', 'Total')->width('100px')->render(function ($order) {
                        return number_format($order->total_minor / 100, 2).' '.($order->currency ?? 'RUB');
                    }),
                    TD::make('status', 'Status')->width('100px')->render(function ($order) {
                        $badges = [
                            'pending' => 'warning', 'paid' => 'success', 'completed' => 'success',
                            'cancelled' => 'danger', 'refunded' => 'info', 'failed' => 'danger',
                        ];
                        $badge = $badges[$order->status] ?? 'secondary';
                        return '<span class="badge badge-'.$badge.'">'.ucfirst($order->status).'</span>';
                    }),
                    TD::make('created_at', 'Created')->width('130px')->sort()->render(function ($order) {
                        return $order->created_at?->diffForHumans();
                    }),
                    TD::make('actions', 'Actions')->width('80px')->render(function ($order) {
                        return Link::make('View')
                            ->route('platform.order.view', $order->id)
                            ->icon('eye')
                            ->class('btn btn-sm btn-outline-primary')
                            ->toHtml();
                    }),
                ];
            }
        };
        $recentOrdersTable->title('Recent Orders');

        // ===== RECENT ENROLLMENTS TABLE =====
        $recentEnrollmentsTable = new class('recent_enrollments') extends Table
        {
            protected $target = 'recent_enrollments';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->width('50px')->sort(),
                    TD::make('track.cover', 'Track')->width('60px')->render(function ($enrollment) {
                        $track = $enrollment->track;
                        if (!$track) return '-';
                        $img = $track->cover_image
                            ? '<img src="'.$track->cover_image.'" class="rounded" width="40" height="40" style="object-fit:cover;">'
                            : '<div class="rounded bg-primary d-flex align-items-center justify-content-center" style="width:40px;height:40px;font-size:10px;font-weight:600;color:white;">'.strtoupper(mb_substr($track->title, 0, 1)).'</div>';
                        return $img;
                    }),
                    TD::make('user', 'Student')->render(function ($enrollment) {
                        $user = $enrollment->user;
                        if (!$user) return 'N/A';
                        $avatar = $user->avatar_url
                            ? '<img src="'.$user->avatar_url.'" class="rounded-circle me-2" width="24" height="24">'
                            : '<div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center me-2" style="width:24px;height:24px;font-size:10px;font-weight:600;">'.strtoupper($user->avatar_initials).'</div>';
                        return $avatar . '<span>'.$user->name.'</span><br><small class="text-muted">'.$user->email.'</small>';
                    }),
                    TD::make('track.title', 'Track')->render(function ($enrollment) {
                        $track = $enrollment->track;
                        if (!$track) return 'N/A';
                        return '<strong>'.$track->title.'</strong><br><small class="text-muted">'.$track->section?->title ?? 'No Section'.'</small>';
                    }),
                    TD::make('progress', 'Progress')->width('120px')->render(function ($enrollment) {
                        $progress = $enrollment->progress ?? 0;
                        return '<div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-'.($progress >= 100 ? 'success' : 'primary').'" role="progressbar" style="width: '.$progress.'%" aria-valuenow="'.$progress.'" aria-valuemin="0" aria-valuemax="100"></div>
                        </div><small>'.number_format($progress, 1).'%</small>';
                    }),
                    TD::make('status', 'Status')->width('100px')->render(function ($enrollment) {
                        $badges = [
                            'active' => 'success', 'completed' => 'primary', 'expired' => 'warning',
                            'cancelled' => 'danger', 'refunded' => 'info', 'pending' => 'secondary',
                        ];
                        $badge = $badges[$enrollment->status] ?? 'secondary';
                        return '<span class="badge badge-'.$badge.'">'.ucfirst($enrollment->status).'</span>';
                    }),
                    TD::make('created_at', 'Enrolled')->width('130px')->sort()->render(function ($enrollment) {
                        return $enrollment->created_at?->diffForHumans();
                    }),
                ];
            }
        };
        $recentEnrollmentsTable->title('Recent Enrollments');

        return [
            // Stats Grid
            new Card($statCards, 'Overview Statistics', 'fas fa-chart-bar'),
            
            // Charts Row (placeholder for chart.js integration)
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('charts_placeholder')
                                ->title('Charts')
                                ->readonly()
                                ->help('📊 Chart.js integration available - add charts for users, orders, revenue trends over 30 days')
                                ->class('text-center py-4 text-muted'),
                        ];
                    }
                },
                'Trends (Last 30 Days)',
                'fas fa-chart-line'
            ),

            // Recent Users
            new Card($recentUsersTable, 'Recent Users', 'fas fa-users'),

            // Recent Orders
            new Card($recentOrdersTable, 'Recent Orders', 'fas fa-shopping-cart'),

            // Recent Enrollments
            new Card($recentEnrollmentsTable, 'Recent Enrollments', 'fas fa-user-graduate'),
        ];
    }
}
