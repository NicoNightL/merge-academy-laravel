<?php

namespace App\Orchid\Screens\Section;

use App\Models\Catalog\Section;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class SectionListScreen extends BaseListScreen
{
    protected string $defaultSort = 'sort_order';
    protected string $defaultSortDirection = 'asc';

    protected array $filterableColumns = [
        'is_active' => ['type' => 'boolean'],
    ];

    protected array $searchableColumns = ['title', 'slug', 'description'];

    public function name(): ?string
    {
        return 'Sections';
    }

    public function description(): ?string
    {
        return 'Manage course sections/categories';
    }

    protected function getResourceName(): string
    {
        return 'sections';
    }

    protected function getResourceTitle(): string
    {
        return 'Sections';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-folder';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Section::query()
            ->withCount(['tracks', 'tracks as published_tracks_count' => fn($q) => $q->where('is_published', true)])
            ->with('parent');
    }

    protected function getFilters(): iterable
    {
        return [
            CheckBox::make('is_active')
                ->title('Active Only')
                ->value('1')
                ->sendTrueOrFalse(),

            Select::make('parent_id')
                ->title('Parent Section')
                ->options([0 => 'Top Level'] + Section::whereNull('parent_id')->pluck('title', 'id')->toArray())
                ->empty('All')
                ->class('w-100'),
        ];
    }

    protected function getTableColumns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('60px')->sort(),
            TD::make('icon', 'Icon')->width('60px')->render(function (Section $section) {
                if ($section->icon) {
                    return '<div class="d-flex align-items-center justify-content-center" style="width:48px;height:48px;"><i class="'.$section->icon.' fa-2x text-primary"></i></div>';
                }
                return '<div class="rounded bg-gradient-primary d-flex align-items-center justify-content-center" style="width:48px;height:48px;font-size:18px;color:white;">'.strtoupper(mb_substr($section->title, 0, 1)).'</div>';
            }),
            TD::make('title', 'Title')->sort()->render(function (Section $section) {
                $icon = $section->icon
                    ? '<i class="'.$section->icon.' me-2 text-primary"></i>'
                    : '<span class="rounded bg-gradient-primary d-inline-flex align-items-center justify-content-center me-2" style="width:28px;height:28px;font-size:12px;color:white;">'.strtoupper(mb_substr($section->title, 0, 1)).'</span>';
                $badges = [];
                if ($section->is_active) $badges[] = '<span class="badge badge-success me-1">Active</span>';
                else $badges[] = '<span class="badge badge-secondary me-1">Inactive</span>';
                if ($section->parent) $badges[] = '<span class="badge badge-info me-1">Sub: '.$section->parent->title.'</span>';
                return $icon . '<strong>'.$section->title.'</strong><br><small class="text-muted">'.$section->slug.'</small><br>'.implode(' ', $badges);
            }),
            TD::make('description', 'Description')->render(function (Section $section) {
                return $section->description ? mb_strimwidth($section->description, 0, 100, '...') : '<span class="text-muted">—</span>';
            }),
            TD::make('tracks_count', 'Tracks')->width('80px')->sort()->render(function (Section $section) {
                return '<span class="fw-bold">'.$section->tracks_count.'</span>';
            }),
            TD::make('published_tracks_count', 'Published')->width('80px')->sort()->render(function (Section $section) {
                return '<span class="fw-bold text-success">'.$section->published_tracks_count.'</span>';
            }),
            TD::make('sort_order', 'Order')->width('70px')->sort()->render(function (Section $section) {
                return '<input type="number" class="form-control form-control-sm text-center" value="'.$section->sort_order.'" style="width:60px;">';
            }),
            TD::make('is_active', 'Status')->width('90px')->sort()->render(function (Section $section) {
                return $section->is_active
                    ? '<span class="badge badge-success">Active</span>'
                    : '<span class="badge badge-secondary">Inactive</span>';
            }),
            TD::make('created_at', 'Created')->width('120px')->sort()->render(function (Section $section) {
                return (section->created_at ? section->created_at->format('d M Y') : '<span class="text-muted">—</span>');
            }),
            TD::make('actions', 'Actions')->width('100px')->render(function (Section $section) {
                return Link::make('Edit')
                    ->route('platform.section.edit', $section->id)
                    ->icon('pencil')
                    ->class('btn btn-sm btn-outline-secondary')
                    ->toHtml();
            }),
        ];
    }
}
