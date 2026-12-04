<?php

namespace App\Orchid\Screens\Achievement;

use App\Models\Gamification\Achievement;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class AchievementListScreen extends BaseListScreen
{
    protected string $defaultSort = 'sort_order';
    protected string $defaultSortDirection = 'asc';

    protected array $filterableColumns = [
        'type' => ['type' => 'select'],
        'is_active' => ['type' => 'boolean'],
    ];

    protected array $searchableColumns = ['title', 'description', 'code'];

    public function name(): ?string
    {
        return 'Achievements';
    }

    public function description(): ?string
    {
        return 'Manage gamification achievements';
    }

    protected function getResourceName(): string
    {
        return 'achievements';
    }

    protected function getResourceTitle(): string
    {
        return 'Achievements';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-trophy';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Achievement::query()
            ->withCount('users');
    }

    protected function getFilters(): iterable
    {
        return [
            Select::make('type')
                ->title('Type')
                ->options([
                    '' => 'All',
                    'course_completion' => 'Course Completion',
                    'streak' => 'Streak',
                    'xp_milestone' => 'XP Milestone',
                    'social' => 'Social',
                    'special' => 'Special',
                    'custom' => 'Custom',
                ])
                ->empty('All Types')
                ->class('w-100'),

            CheckBox::make('is_active')
                ->title('Active Only')
                ->value('1')
                ->sendTrueOrFalse(),
        ];
    }

    protected function getTableColumns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('60px')->sort(),
            TD::make('icon', 'Icon')->width('60px')->render(function (Achievement $achievement) {
                $icon = $achievement->icon ?? 'fas fa-trophy';
                $color = $achievement->color ?? '#fbbf24';
                return '<div class="d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:'.$color.'20;border-radius:8px;"><i class="'.$icon.' fa-2x" style="color:'.$color.'"></i></div>';
            }),
            TD::make('title', 'Title')->sort()->render(function (Achievement $achievement) {
                $badges = [];
                if ($achievement->is_active) $badges[] = '<span class="badge badge-success me-1">Active</span>';
                else $badges[] = '<span class="badge badge-secondary me-1">Inactive</span>';
                if ($achievement->is_secret) $badges[] = '<span class="badge badge-dark me-1">Secret</span>';
                return '<strong>'.$achievement->title.'</strong><br><small class="text-muted">'.$achievement->code.'</small><br>'.implode(' ', $badges);
            }),
            TD::make('type', 'Type')->width('130px')->sort()->render(function (Achievement $achievement) {
                $labels = [
                    'course_completion' => 'Course Completion',
                    'streak' => 'Streak',
                    'xp_milestone' => 'XP Milestone',
                    'social' => 'Social',
                    'special' => 'Special',
                    'custom' => 'Custom',
                ];
                return $labels[$achievement->type] ?? $achievement->type;
            }),
            TD::make('xp_reward', 'XP Reward')->width('100px')->sort()->render(function (Achievement $achievement) {
                return '<span class="fw-bold text-warning"><i class="fas fa-gem me-1"></i>'.number_format($achievement->xp_reward).'</span>';
            }),
            TD::make('users_count', 'Earned By')->width('90px')->sort()->render(function (Achievement $achievement) {
                return '<span class="fw-bold">'.$achievement->users_count.'</span>';
            }),
            TD::make('sort_order', 'Order')->width('70px')->sort()->render(function (Achievement $achievement) {
                return '<input type="number" class="form-control form-control-sm text-center" value="'.$achievement->sort_order.'" style="width:60px;">';
            }),
            TD::make('is_active', 'Status')->width('90px')->sort()->render(function (Achievement $achievement) {
                return $achievement->is_active
                    ? '<span class="badge badge-success">Active</span>'
                    : '<span class="badge badge-secondary">Inactive</span>';
            }),
            TD::make('created_at', 'Created')->width('120px')->sort()->render(function (Achievement $achievement) {
                return (achievement->created_at ? achievement->created_at->format('d M Y') : '<span class="text-muted">—</span>');
            }),
            TD::make('actions', 'Actions')->width('130px')->render(function (Achievement $achievement) {
                return Link::make('View')
                    ->route('platform.achievement.view', $achievement->id)
                    ->icon('eye')
                    ->class('btn btn-sm btn-outline-primary me-1')
                    ->toHtml().
                Link::make('Edit')
                    ->route('platform.achievement.edit', $achievement->id)
                    ->icon('pencil')
                    ->class('btn btn-sm btn-outline-secondary me-1')
                    ->toHtml().
                ($achievement->is_active
                    ? Link::make('Deactivate')
                        ->route('platform.achievement.deactivate', $achievement->id)
                        ->icon('toggle-off')
                        ->class('btn btn-sm btn-outline-warning')
                        ->confirm('Deactivate?')
                        ->method('POST')
                        ->toHtml()
                    : Link::make('Activate')
                        ->route('platform.achievement.activate', $achievement->id)
                        ->icon('toggle-on')
                        ->class('btn btn-sm btn-outline-success')
                        ->confirm('Activate?')
                        ->method('POST')
                        ->toHtml()
                );
            }),
        ];
    }
}
