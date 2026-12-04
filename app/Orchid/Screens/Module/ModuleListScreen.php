<?php

namespace App\Orchid\Screens\Module;

use App\Models\Catalog\Module;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class ModuleListScreen extends BaseListScreen
{
    protected string $defaultSort = 'sort_order';
    protected string $defaultSortDirection = 'asc';

    protected array $filterableColumns = [
        'track_id' => ['type' => 'select'],
        'is_published' => ['type' => 'boolean'],
        'is_free' => ['type' => 'boolean'],
    ];

    protected array $searchableColumns = ['title', 'description'];

    public function name(): ?string
    {
        return 'Modules';
    }

    public function description(): ?string
    {
        return 'Manage course modules';
    }

    protected function getResourceName(): string
    {
        return 'modules';
    }

    protected function getResourceTitle(): string
    {
        return 'Modules';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-book';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Module::query()
            ->with(['track', 'lessons'])
            ->withCount(['lessons', 'lessons as published_lessons_count' => fn($q) => $q->where('is_published', true)]);
    }

    protected function getFilters(): iterable
    {
        return [
            Select::make('track_id')
                ->title('Track')
                ->options(\App\Models\Catalog\Track::pluck('title', 'id')->toArray())
                ->empty('All Tracks')
                ->class('w-100'),

            CheckBox::make('is_published')
                ->title('Published Only')
                ->value('1')
                ->sendTrueOrFalse(),

            CheckBox::make('is_free')
                ->title('Free Only')
                ->value('1')
                ->sendTrueOrFalse(),
        ];
    }

    protected function getTableColumns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('60px')->sort(),
            TD::make('title', 'Title')->sort()->render(function (Module $module) {
                $badges = [];
                if ($module->is_published) $badges[] = '<span class="badge badge-success me-1">Published</span>';
                else $badges[] = '<span class="badge badge-secondary me-1">Draft</span>';
                if ($module->is_free) $badges[] = '<span class="badge badge-info me-1">Free</span>';
                return '<strong>'.$module->title.'</strong><br><small class="text-muted">'.(module->track && module->track->title ? module->track->title : 'No Track').'</small><br>'.implode(' ', $badges);
            }),
            TD::make('track.title', 'Track')->sort()->render(function (Module $module) {
                return $module->track
                    ? '<span class="badge badge-primary">'.$module->track->title.'</span>'
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('sort_order', 'Order')->width('70px')->sort()->render(function (Module $module) {
                return '<input type="number" class="form-control form-control-sm text-center" value="'.$module->sort_order.'" style="width:60px;">';
            }),
            TD::make('lessons_count', 'Lessons')->width('80px')->sort()->render(function (Module $module) {
                return '<span class="fw-bold">'.$module->lessons_count.'</span> <small class="text-muted">('.$module->published_lessons_count.' published)</small>';
            }),
            TD::make('is_published', 'Status')->width('90px')->sort()->render(function (Module $module) {
                return $module->is_published
                    ? '<span class="badge badge-success">Published</span>'
                    : '<span class="badge badge-secondary">Draft</span>';
            }),
            TD::make('is_free', 'Access')->width('80px')->sort()->render(function (Module $module) {
                return $module->is_free
                    ? '<span class="badge badge-info">Free</span>'
                    : '<span class="badge badge-secondary">Locked</span>';
            }),
            TD::make('estimated_minutes', 'Duration')->width('90px')->sort()->render(function (Module $module) {
                return $module->estimated_minutes
                    ? $module->estimated_minutes.' min'
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('created_at', 'Created')->width('120px')->sort()->render(function (Module $module) {
                return (module->created_at ? module->created_at->format('d M Y') : '<span class="text-muted">—</span>');
            }),
            TD::make('actions', 'Actions')->width('160px')->render(function (Module $module) {
                return Link::make('View')
                    ->route('platform.module.view', $module->id)
                    ->icon('eye')
                    ->class('btn btn-sm btn-outline-primary me-1')
                    ->toHtml().
                Link::make('Edit')
                    ->route('platform.module.edit', $module->id)
                    ->icon('pencil')
                    ->class('btn btn-sm btn-outline-secondary me-1')
                    ->toHtml().
                Link::make('Lessons')
                    ->route('platform.lesson.list', ['module_id' => $module->id])
                    ->icon('list')
                    ->class('btn btn-sm btn-outline-info me-1')
                    ->toHtml().
                ($module->is_published
                    ? Link::make('Unpublish')
                        ->route('platform.module.unpublish', $module->id)
                        ->icon('eye-slash')
                        ->class('btn btn-sm btn-outline-warning')
                        ->confirm('Unpublish this module?')
                        ->method('POST')
                        ->toHtml()
                    : Link::make('Publish')
                        ->route('platform.module.publish', $module->id)
                        ->icon('eye')
                        ->class('btn btn-sm btn-outline-success')
                        ->confirm('Publish this module?')
                        ->method('POST')
                        ->toHtml()
                );
            }),
        ];
    }
}
