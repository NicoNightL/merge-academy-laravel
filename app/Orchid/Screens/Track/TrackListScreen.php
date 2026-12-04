<?php

namespace App\Orchid\Screens\Track;

use App\Models\Catalog\Track;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class TrackListScreen extends BaseListScreen
{
    protected string $defaultSort = 'sort_order';
    protected string $defaultSortDirection = 'asc';

    protected array $filterableColumns = [
        'section_id' => ['type' => 'select'],
        'is_published' => ['type' => 'boolean'],
        'is_free' => ['type' => 'boolean'],
        'difficulty' => ['type' => 'select'],
    ];

    protected array $searchableColumns = ['title', 'slug', 'description'];

    public function name(): ?string
    {
        return 'Tracks';
    }

    public function description(): ?string
    {
        return 'Manage learning tracks';
    }

    protected function getResourceName(): string
    {
        return 'tracks';
    }

    protected function getResourceTitle(): string
    {
        return 'Tracks';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-route';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Track::query()
            ->with(['section', 'creator', 'modules'])
            ->withCount(['modules', 'enrollments']);
    }

    protected function getFilters(): iterable
    {
        return [
            Select::make('section_id')
                ->title('Section')
                ->options(\App\Models\Catalog\Section::pluck('title', 'id')->toArray())
                ->empty('All Sections')
                ->class('w-100'),

            Select::make('difficulty')
                ->title('Difficulty')
                ->options([
                    '' => 'All',
                    'beginner' => 'Beginner',
                    'intermediate' => 'Intermediate',
                    'advanced' => 'Advanced',
                    'expert' => 'Expert',
                ])
                ->empty('All Difficulties')
                ->class('w-100'),

            CheckBox::make('is_published')
                ->title('Published Only')
                ->value('1')
                ->sendTrueOrFalse(),

            CheckBox::make('is_free')
                ->title('Free Only')
                ->value('1')
                ->sendTrueOrFalse(),

            DateTimer::make('created_from')
                ->title('Created From')
                ->type('date')
                ->format('Y-m-d')
                ->class('w-100'),

            DateTimer::make('created_to')
                ->title('Created To')
                ->type('date')
                ->format('Y-m-d')
                ->class('w-100'),
        ];
    }

    protected function getTableColumns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('60px')->sort(),
            TD::make('cover', 'Cover')->width('70px')->render(function (Track $track) {
                if ($track->cover_image) {
                    return '<img src="'.$track->cover_image.'" class="rounded border" width="60" height="40" style="object-fit:cover;">';
                }
                return '<div class="rounded bg-gradient-primary d-flex align-items-center justify-content-center border" style="width:60px;height:40px;font-size:10px;font-weight:700;color:white;">'.strtoupper(mb_substr($track->title, 0, 2)).'</div>';
            }),
            TD::make('title', 'Title')->sort()->render(function (Track $track) {
                $cover = $track->cover_image
                    ? '<img src="'.$track->cover_image.'" class="rounded me-2" width="32" height="20" style="object-fit:cover;">'
                    : '<div class="rounded bg-gradient-primary d-inline-flex align-items-center justify-content-center me-2" style="width:32px;height:20px;font-size:8px;font-weight:700;color:white;">'.strtoupper(mb_substr($track->title, 0, 2)).'</div>';
                $badges = [];
                if ($track->is_published) $badges[] = '<span class="badge badge-success me-1">Published</span>';
                if ($track->is_free) $badges[] = '<span class="badge badge-info me-1">Free</span>';
                if (!$track->is_published) $badges[] = '<span class="badge badge-secondary me-1">Draft</span>';
                $badgeHtml = implode(' ', $badges);
                return $cover . '<strong>'.$track->title.'</strong><br><small class="text-muted">'.$track->slug.'</small><br>'.$badgeHtml;
            }),
            TD::make('section.title', 'Section')->sort()->render(function (Track $track) {
                return $track->section
                    ? '<span class="badge badge-info">'.$track->section->title.'</span>'
                    : '<span class="text-muted">No Section</span>';
            }),
            TD::make('creator.name', 'Creator')->sort()->render(function (Track $track) {
                return $track->creator
                    ? $track->creator->name.' <small class="text-muted">('.$track->creator->email.')</small>'
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('difficulty', 'Difficulty')->width('110px')->sort()->render(function (Track $track) {
                $colors = [
                    'beginner' => 'success', 'intermediate' => 'info',
                    'advanced' => 'warning', 'expert' => 'danger',
                ];
                $color = $colors[$track->difficulty] ?? 'secondary';
                return '<span class="badge badge-'.$color.'">'.ucfirst($track->difficulty).'</span>';
            }),
            TD::make('modules_count', 'Modules')->width('80px')->sort()->render(function (Track $track) {
                return '<span class="fw-bold">'.$track->modules_count.'</span>';
            }),
            TD::make('enrollments_count', 'Students')->width('80px')->sort()->render(function (Track $track) {
                return '<span class="fw-bold">'.$track->enrollments_count.'</span>';
            }),
            TD::make('price_minor', 'Price')->width('100px')->sort()->render(function (Track $track) {
                if ($track->is_free || $track->price_minor <= 0) {
                    return '<span class="text-success fw-bold">Free</span>';
                }
                return number_format($track->price_minor / 100, 2).' '.($track->currency ?? 'RUB');
            }),
            TD::make('is_published', 'Status')->width('100px')->sort()->render(function (Track $track) {
                return $track->is_published
                    ? '<span class="badge badge-success"><i class="fas fa-check me-1"></i>Published</span>'
                    : '<span class="badge badge-secondary"><i class="fas fa-edit me-1"></i>Draft</span>';
            }),
            TD::make('sort_order', 'Order')->width('70px')->sort()->render(function (Track $track) {
                return '<input type="number" class="form-control form-control-sm text-center" value="'.$track->sort_order.'" style="width:60px;">';
            }),
            TD::make('created_at', 'Created')->width('120px')->sort()->render(function (Track $track) {
                return (track->created_at ? track->created_at->format('d M Y') : '<span class="text-muted">—</span>');
            }),
            TD::make('actions', 'Actions')->width('180px')->render(function (Track $track) {
                return Link::make('View')
                    ->route('platform.track.view', $track->id)
                    ->icon('eye')
                    ->class('btn btn-sm btn-outline-primary me-1')
                    ->toHtml().
                Link::make('Edit')
                    ->route('platform.track.edit', $track->id)
                    ->icon('pencil')
                    ->class('btn btn-sm btn-outline-secondary me-1')
                    ->toHtml().
                Link::make('Modules')
                    ->route('platform.module.list', ['track_id' => $track->id])
                    ->icon('book')
                    ->class('btn btn-sm btn-outline-info me-1')
                    ->toHtml().
                ($track->is_published
                    ? Link::make('Unpublish')
                        ->route('platform.track.unpublish', $track->id)
                        ->icon('eye-slash')
                        ->class('btn btn-sm btn-outline-warning')
                        ->confirm('Unpublish this track?')
                        ->method('POST')
                        ->toHtml()
                    : Link::make('Publish')
                        ->route('platform.track.publish', $track->id)
                        ->icon('eye')
                        ->class('btn btn-sm btn-outline-success')
                        ->confirm('Publish this track?')
                        ->method('POST')
                        ->toHtml()
                );
            }),
        ];
    }
}
