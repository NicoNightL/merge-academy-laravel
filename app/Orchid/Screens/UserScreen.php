<?php

namespace App\Orchid\Screens;

use App\Models\Auth\User;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class UserScreen extends Screen
{
    public function name(): ?string
    {
        return 'Users';
    }

    public function description(): ?string
    {
        return 'Manage users and roles';
    }

    public function query(): iterable
    {
        return [
            'users' => User::query()
                ->with('roles')
                ->latest()
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable {}

    public function layout(): iterable
    {
        $table = new class('users') extends Table
        {
            protected $target = 'users';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('name', 'Name')->sort(),
                    TD::make('email', 'Email')->sort(),
                    TD::make('roles', 'Roles')->render(function (User $u) {
                        return $u->roles->pluck('name')->implode(', ') ?: '-';
                    }),
                    TD::make('email_verified_at', 'Verified')->width('180px')->render(function (User $u) {
                        return $u->email_verified_at
                        ? '<span class="badge badge-success">Yes</span>'
                        : '<span class="badge badge-secondary">No</span>';
                    }),
                    TD::make('created_at', 'Registered')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (User $u) {
                        return Link::make('View')
                            ->route('platform.user.view', $u->id)
                            ->icon('eye')
                            ->class('btn btn-sm btn-outline-primary me-1')
                            ->toHtml().
                        Link::make('Edit')
                            ->route('platform.user.edit', $u->id)
                            ->icon('pencil')
                            ->class('btn btn-sm btn-outline-secondary me-1')
                            ->toHtml().
                        Link::make('Delete')
                            ->route('platform.user.destroy', $u->id)
                            ->icon('trash')
                            ->class('btn btn-sm btn-outline-danger')
                            ->confirm('Are you sure you want to delete this user?')
                            ->toHtml();
                    }),
                ];
            }
        };
        $table->title('Users');

        return [$table];
    }
}
