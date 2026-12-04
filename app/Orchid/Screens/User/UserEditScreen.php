<?php

namespace App\Orchid\Screens\User;

use App\Models\Auth\User;
use App\Orchid\Screens\BaseEditScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Password;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Card;
use Orchid\Screen\Screen;

class UserEditScreen extends BaseEditScreen
{
    public function name(): ?string
    {
        return 'Edit User';
    }

    public function description(): ?string
    {
        return 'Edit user account details';
    }

    protected function getResourceName(): string
    {
        return 'user';
    }

    protected function getResourceRoute(): string
    {
        return 'platform.user';
    }

    protected function getModel(): string
    {
        return User::class;
    }

    protected function getTitleField(): string
    {
        return 'name';
    }

    protected function getIcon(): string
    {
        return 'fas fa-user-edit';
    }

    public function query(User $user): iterable
    {
        return [
            'user' => $user->load('roles'),
        ];
    }

    protected function getFormFields(): iterable
    {
        return [
            // ===== BASIC INFO TAB =====
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('user.name')
                                ->title('Full Name')
                                ->placeholder('John Doe')
                                ->required()
                                ->help('User's full name'),

                            Input::make('user.email')
                                ->title('Email Address')
                                ->type('email')
                                ->placeholder('john@example.com')
                                ->required()
                                ->help('Must be unique'),

                            Input::make('user.phone')
                                ->title('Phone Number')
                                ->type('tel')
                                ->placeholder('+7 (999) 123-45-67')
                                ->mask('+7 (999) 999-99-99')
                                ->help('Optional phone number'),

                            Password::make('user.password')
                                ->title('New Password')
                                ->placeholder('Leave blank to keep current')
                                ->help('Minimum 8 characters. Leave blank to keep current password.'),

                            Password::make('user.password_confirmation')
                                ->title('Confirm New Password')
                                ->placeholder('••••••••')
                                ->help('Must match new password'),
                        ];
                    }
                },
                'Basic Information',
                'fas fa-user'
            ),

            // ===== ROLE & PERMISSIONS TAB =====
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Select::make('user.roles')
                                ->title('Roles')
                                ->multiple()
                                ->options([
                                    'student' => 'Student',
                                    'instructor' => 'Instructor',
                                    'moderator' => 'Moderator',
                                    'admin' => 'Admin',
                                ])
                                ->help('Assign one or more roles'),

                            CheckBox::make('user.is_active')
                                ->title('Active')
                                ->value(true)
                                ->sendTrueOrFalse()
                                ->help('User can log in and access the platform'),

                            CheckBox::make('user.is_verified')
                                ->title('Email Verified')
                                ->value(false)
                                ->sendTrueOrFalse()
                                ->help('Email has been verified'),
                        ];
                    }
                },
                'Roles & Permissions',
                'fas fa-shield-alt'
            ),

            // ===== PROFILE TAB =====
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('user.bio')
                                ->title('Bio')
                                ->type('textarea')
                                ->rows(4)
                                ->placeholder('Tell us about yourself...')
                                ->help('Short biography'),

                            Input::make('user.timezone')
                                ->title('Timezone')
                                ->placeholder('Europe/Moscow')
                                ->help('User's timezone'),

                            DateTimer::make('user.birth_date')
                                ->title('Birth Date')
                                ->type('date')
                                ->format('Y-m-d')
                                ->help('Optional'),
                        ];
                    }
                },
                'Profile',
                'fas fa-id-card'
            ),

            // ===== AVATAR TAB =====
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('user.avatar')
                                ->title('Avatar')
                                ->type('file')
                                ->accept('image/*')
                                ->help('Upload a new avatar image (max 2MB, JPG/PNG/WebP)'),
                        ];
                    }
                },
                'Avatar',
                'fas fa-image'
            ),

            // ===== STATISTICS TAB (Read-only) =====
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('user.stats.total_enrollments')
                                ->title('Total Enrollments')
                                ->type('number')
                                ->readonly()
                                ->popover('All enrollments'),

                            Input::make('user.stats.active_enrollments')
                                ->title('Active Enrollments')
                                ->type('number')
                                ->readonly()
                                ->popover('Currently active'),

                            Input::make('user.stats.completed_tracks')
                                ->title('Completed Tracks')
                                ->type('number')
                                ->readonly()
                                ->popover('Fully completed tracks'),

                            Input::make('user.stats.total_xp')
                                ->title('Total XP')
                                ->type('number')
                                ->readonly()
                                ->popover('Experience points earned'),

                            Input::make('user.stats.achievements')
                                ->title('Achievements')
                                ->type('number')
                                ->readonly()
                                ->popover('Unlocked achievements'),

                            Input::make('user.stats.certificates')
                                ->title('Certificates')
                                ->type('number')
                                ->readonly()
                                ->popover('Earned certificates'),

                            Input::make('user.stats.total_spent')
                                ->title('Total Spent')
                                ->type('number')
                                ->readonly()
                                ->popover('Total amount spent')
                                ->prefix('RUB '),

                            Input::make('user.stats.orders_count')
                                ->title('Orders')
                                ->type('number')
                                ->readonly()
                                ->popover('Total orders placed'),
                        ];
                    }
                },
                'Statistics',
                'fas fa-chart-bar'
            ),
        ];
    }

    protected function validationRules(): array
    {
        $userId = $this->getModelInstance()?->id;
        return [
            'user.name' => 'required|string|max:255',
            'user.email' => 'required|email|max:255|unique:users,email,'.$userId,
            'user.phone' => 'nullable|string|max:20',
            'user.password' => 'nullable|string|min:8|confirmed',
            'user.roles' => 'nullable|array',
            'user.roles.*' => 'string|in:student,instructor,moderator,admin',
            'user.is_active' => 'boolean',
            'user.is_verified' => 'boolean',
            'user.bio' => 'nullable|string',
            'user.timezone' => 'nullable|string|max:50',
            'user.birth_date' => 'nullable|date|before:today',
            'user.avatar' => 'nullable|file|image|max:2048',
        ];
    }

    protected function beforeSave(array $data): array
    {
        if (!empty($data['user']['password'])) {
            $data['user']['password'] = bcrypt($data['user']['password']);
        } else {
            unset($data['user']['password'], $data['user']['password_confirmation']);
        }
        return $data;
    }

    protected function afterSave(User $user, array $data): void
    {
        if (isset($data['user']['roles'])) {
            $user->syncRoles($data['user']['roles']);
        }
    }
}
