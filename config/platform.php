<?php

use App\Models\Auth\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return [
    'prefix' => 'admin',
    'middleware' => ['web', 'auth'],
    'models' => [
        'User' => User::class,
        'Role' => Role::class,
        'Permission' => Permission::class,
    ],
    'resources' => [],
    'menu' => [
        [
            'name' => 'Dashboard',
            'icon' => 'icon-chart-pie',
            'route' => 'platform.main',
        ],
        [
            'name' => 'Sections',
            'icon' => 'icon-layers',
            'route' => 'platform.sections',
        ],
        [
            'name' => 'Tracks',
            'icon' => 'icon-road',
            'route' => 'platform.tracks',
        ],
        [
            'name' => 'Modules',
            'icon' => 'icon-box',
            'route' => 'platform.modules',
        ],
        [
            'name' => 'Lessons',
            'icon' => 'icon-book',
            'route' => 'platform.lessons',
        ],
        [
            'name' => 'Quiz Questions',
            'icon' => 'icon-question-circle',
            'route' => 'platform.quiz-questions',
        ],
        [
            'name' => 'Code Tasks',
            'icon' => 'icon-code',
            'route' => 'platform.code-tasks',
        ],
        [
            'name' => 'Enrollments',
            'icon' => 'icon-users',
            'route' => 'platform.enrollments',
        ],
        [
            'name' => 'Submissions',
            'icon' => 'icon-cloud-upload',
            'route' => 'platform.submissions',
        ],
        [
            'name' => 'Orders',
            'icon' => 'icon-shopping-bag',
            'route' => 'platform.orders',
        ],
        [
            'name' => 'Payments',
            'icon' => 'icon-credit-card',
            'route' => 'platform.payments',
        ],
        [
            'name' => 'Promo Codes',
            'icon' => 'icon-tag',
            'route' => 'platform.promo-codes',
        ],
        [
            'name' => 'Certificates',
            'icon' => 'icon-award',
            'route' => 'platform.certificates',
        ],
        [
            'name' => 'Achievements',
            'icon' => 'icon-trophy',
            'route' => 'platform.achievements',
        ],
        [
            'name' => 'Users',
            'icon' => 'icon-user',
            'route' => 'platform.users',
        ],
    ],
    'dashboard' => 'platform.main',
    'login' => 'platform.login',
    'logout' => 'platform.logout',
    'profile' => 'platform.main',
    'forgot_password' => 'password.request',
    'reset_password' => 'password.reset',
    'email_verification' => 'verification.notice',
    'maintenance' => [
        'enabled' => false,
        'message' => 'System under maintenance',
    ],
    'dashboard_widgets' => [],
];
