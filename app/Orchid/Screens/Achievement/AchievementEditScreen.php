<?php

namespace App\Orchid\Screens\Achievement;

use App\Models\Gamification\Achievement;
use App\Orchid\Screens\BaseEditScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Card;
use Orchid\Screen\Screen;

class AchievementEditScreen extends BaseEditScreen
{
    public function name(): ?string
    {
        return 'Edit Achievement';
    }

    public function description(): ?string
    {
        return 'Edit achievement details';
    }

    protected function getResourceName(): string
    {
        return 'achievement';
    }

    protected function getResourceRoute(): string
    {
        return 'platform.achievement';
    }

    protected function getModel(): string
    {
        return Achievement::class;
    }

    protected function getTitleField(): string
    {
        return 'title';
    }

    protected function getIcon(): string
    {
        return 'fas fa-trophy';
    }

    public function query(Achievement $achievement): iterable
    {
        return [
            'achievement' => $achievement->loadCount('users'),
        ];
    }

    protected function getFormFields(): iterable
    {
        return [
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('achievement.title')
                                ->title('Title')
                                ->placeholder('First Steps')
                                ->required()
                                ->help('Achievement name'),

                            Input::make('achievement.code')
                                ->title('Code (Unique)')
                                ->placeholder('first_steps')
                                ->required()
                                ->help('Unique identifier for code references'),

                            Select::make('achievement.type')
                                ->title('Type')
                                ->options([
                                    'course_completion' => 'Course Completion',
                                    'streak' => 'Streak',
                                    'xp_milestone' => 'XP Milestone',
                                    'social' => 'Social',
                                    'special' => 'Special',
                                    'custom' => 'Custom',
                                ])
                                ->empty('Select type')
                                ->required(),

                            Input::make('achievement.sort_order')
                                ->title('Sort Order')
                                ->type('number')
                                ->value(0)
                                ->help('Display order'),
                        ];
                    }
                },
                'Basic Information',
                'fas fa-info-circle'
            ),

            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            TextArea::make('achievement.description')
                                ->title('Description')
                                ->rows(4)
                                ->placeholder('Achievement description shown to users...')
                                ->help('What this achievement represents'),

                            TextArea::make('achievement.criteria')
                                ->title('Unlock Criteria')
                                ->rows(3)
                                ->placeholder('Complete your first lesson')
                                ->help('How to unlock this achievement'),

                            Input::make('achievement.icon')
                                ->title('Font Awesome Icon')
                                ->placeholder('fas fa-trophy')
                                ->help('Font Awesome 5 class'),

                            Input::make('achievement.color')
                                ->title('Theme Color')
                                ->type('color')
                                ->value('#fbbf24')
                                ->help('Badge/icon color'),
                        ];
                    }
                },
                'Details & Appearance',
                'fas fa-palette'
            ),

            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('achievement.xp_reward')
                                ->title('XP Reward')
                                ->type('number')
                                ->min(0)
                                ->value(0)
                                ->help('XP awarded on unlock'),

                            CheckBox::make('achievement.is_active')
                                ->title('Active')
                                ->value(true)
                                ->sendTrueOrFalse()
                                ->help('Available for unlocking'),

                            CheckBox::make('achievement.is_secret')
                                ->title('Secret Achievement')
                                ->value(false)
                                ->sendTrueOrFalse()
                                ->help('Hidden until unlocked'),

                            CheckBox::make('achievement.is_repeatable')
                                ->title('Repeatable')
                                ->value(false)
                                ->sendTrueOrFalse()
                                ->help('Can be earned multiple times'),
                        ];
                    }
                },
                'Rewards & Settings',
                'fas fa-gem'
            ),

            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('achievement.stats.users_count')
                                ->title('Times Earned')
                                ->type('number')
                                ->readonly()
                                ->popover('Number of users who earned this'),

                            Input::make('achievement.stats.total_xp_awarded')
                                ->title('Total XP Awarded')
                                ->type('number')
                                ->readonly()
                                ->popover('XP reward * times earned'),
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
        $achievementId = $this->getModelInstance()?->id;
        return [
            'achievement.title' => 'required|string|max:255',
            'achievement.code' => 'required|string|max:100|unique:achievements,code,'.$achievementId,
            'achievement.type' => 'required|in:course_completion,streak,xp_milestone,social,special,custom',
            'achievement.description' => 'nullable|string',
            'achievement.criteria' => 'nullable|string',
            'achievement.icon' => 'nullable|string|max:100',
            'achievement.color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'achievement.xp_reward' => 'nullable|integer|min:0',
            'achievement.is_active' => 'boolean',
            'achievement.is_secret' => 'boolean',
            'achievement.is_repeatable' => 'boolean',
            'achievement.sort_order' => 'nullable|integer|min:0',
        ];
    }
}
