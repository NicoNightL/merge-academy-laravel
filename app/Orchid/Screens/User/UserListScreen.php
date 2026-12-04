<?php

namespace App\Orchid\Screens\User;

use App\Models\Auth\User;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class UserListScreen extends BaseListScreen
{
    protected string $defaultSort = 'created_at';
    protected string $defaultSortDirection = 'desc';

    protected array $filterableColumns = [
        'is_active' => ['type' => 'boolean'],
        'role' => ['type' => 'select'],
    ];

    protected array $searchableColumns = ['name', 'email', 'phone'];

    public function name(): ?string
    {
        return 'Users';
    }

    public function description(): ?string
    {
        return 'Manage all platform users';
    }

    protected function getResourceName(): string
    {
        return 'users';
    }

    protected function getResourceTitle(): string
    {
        return 'Users';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-users';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return User::query()->with('roles');
    }

    protected function getFilters(): iterable
    {
        return [
            Select::make('is_active')
                ->title('Status')
                ->options([
                    '' => 'All',
                    '1' => 'Active',
                    '0' => 'Inactive',
                ])
                ->empty('All')
                ->class('w-100'),

            Select::make('role')
                ->title('Role')
                ->options([
                    '' => 'All Roles',
                    'super-admin' => 'Super Admin',
                    'admin' => 'Admin',
                    'instructor' => 'Instructor',
                    'moderator' => 'Moderator',
                    'student' => 'Student',
                ])
                ->empty('All Roles')
                ->class('w-100'),

            DateTimer::make('created_from')
                ->title('Registered From')
                ->type('date')
                ->format('Y-m-d')
                ->class('w-100'),

            DateTimer::make('created_to')
                ->title('Registered To')
                ->type('date')
                ->format('Y-m-d')
                ->class('w-100'),
        ];
    }

    protected function getTableColumns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('60px')->sort(),
            TD::make('avatar', 'Avatar')->width('60px')->render(function (User $user) {
                $initials = $user->avatar_initials ?? strtoupper(mb_substr($user->name, 0, 2));
                if ($user->avatar_url) {
                    return '<img src="'.$user->avatar_url.'" class="rounded-circle border" width="40" height="40" alt="Avatar">';
                }
                return '<div class="rounded-circle bg-gradient-primary text-white d-flex align-items-center justify-content-center border" style="width:40px;height:40px;font-size:14px;font-weight:700;">'.$initials.'</div>';
            }),
            TD::make('name', 'Name')->sort()->render(function (User $user) {
                $avatar = $user->avatar_url
                    ? '<img src="'.$user->avatar_url.'" class="rounded-circle me-2" width="28" height="28">'
                    : '<div class="rounded-circle bg-gradient-primary text-white d-inline-flex align-items-center justify-content-center me-2" style="width:28px;height:28px;font-size:10px;font-weight:700;">'.strtoupper(mb_substr($user->name, 0, 2)).'</div>';
                return $avatar . '<strong>'.$user->name.'</strong><br><small class="text-muted">'.$user->email.'</small>';
            }),
            TD::make('email', 'Email')->sort()->hide(),
            TD::make('phone', 'Phone')->width('130px')->render(function (User $user) {
                return $user->phone ?? '<span class="text-muted">—</span>';
            }),
            TD::make('roles', 'Roles')->render(function (User $user) {
                if ($user->roles->isEmpty()) {
                    return '<span class="badge badge-secondary">No Role</span>';
                }
                $colors = [
                    'super-admin' => 'dark', 'admin' => 'danger', 'instructor' => 'info',
                    'moderator' => 'warning', 'student' => 'success',
                ];
                return $user->roles->pluck('name')->map(function ($role) use ($colors) {
                    $color = $colors[$role] ?? 'secondary';
                    return '<span class="badge badge-'.$color.' me-1">'.ucfirst(str_replace('-', ' ', $role)).'</span>';
                })->implode(' ');
            }),
            TD::make('is_active', 'Status')->width('100px')->render(function (User $user) {
                return $user->is_active
                    ? '<span class="badge badge-success"><i class="fas fa-check-circle me-1"></i>Active</span>'
                    : '<span class="badge badge-secondary"><i class="fas fa-times-circle me-1"></i>Inactive</span>';
            }),
            TD::make('email_verified_at', 'Email Verified')->width('100px')->sort()->render(function (User $user) {
                return $user->email_verified_at
                    ? '<span class="badge badge-success"><i class="fas fa-check me-1"></i>Verified</span>'
                    : '<span class="badge badge-warning"><i class="fas fa-clock me-1"></i>Pending</span>';
            }),
            TD::make('last_login_at', 'Last Login')->width('130px')->sort()->render(function (User $user) {
                return $user->last_login_at
                    ? $user->last_login_at->diffForHumans()
                    : '<span class="text-muted">Never</span>';
            }),
            TD::make('created_at', 'Registered')->width('130px')->sort()->render(function (User $user) {
                return (user->created_at ? user->created_at->format('d M Y, H:i') : '<span class="text-muted">—</span>');
            }),
            TD::make('actions', 'Actions')->width('100px')->render(function (User $user) {
                return Link::make('Edit')
                    ->route('platform.user.edit', $user->id)
                    ->icon('pencil')
                    ->class('btn btn-sm btn-outline-secondary')
                    ->toHtml();
            }),
        ];
    }
}
