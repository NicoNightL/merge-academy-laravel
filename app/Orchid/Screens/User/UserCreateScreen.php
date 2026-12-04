<?php

namespace App\Orchid\Screens\User;

use App\Models\Auth\User;
use App\Orchid\Screens\BaseEditScreen;
use Illuminate\Validation\Rule;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Password;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Card;
use Orchid\Screen\Layouts\Tabs;
use Orchid\Screen\Screen;

class UserCreateScreen extends BaseEditScreen
{
    public function name(): ?string
    {
        return 'Create User';
    }

    public function description(): ?string
    {
        return 'Create a new user account';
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
        return 'fas fa-user-plus';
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
                                ->title('Password')
                                ->placeholder('••••••••')
                                ->required()
                                ->help('Minimum 8 characters'),

                            Password::make('user.password_confirmation')
                                ->title('Confirm Password')
                                ->placeholder('••••••••')
                                ->required()
                                ->help('Must match password'),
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
                                ->help('Upload an avatar image (max 2MB, JPG/PNG/WebP)'),
                        ];
                    }
                },
                'Avatar',
                'fas fa-image'
            ),
        ];
    }

    protected function validationRules(): array
    {
        return [
            'user.name' => 'required|string|max:255',
            'user.email' => 'required|email|max:255|unique:users,email',
            'user.phone' => 'nullable|string|max:20',
            'user.password' => 'required|string|min:8|confirmed',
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
        $data['user']['password'] = bcrypt($data['user']['password']);
        return $data;
    }

    protected function afterSave(User $user, array $data): void
    {
        if (!empty($data['user']['roles'])) {
            $user->assignRole($data['user']['roles']);
        }
    }
}
