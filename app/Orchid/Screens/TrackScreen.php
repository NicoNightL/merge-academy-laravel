<?php

namespace App\Orchid\Screens;

use App\Models\Catalog\Track;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class TrackScreen extends Screen
{
    public function name(): ?string
    {
        return 'Learning Tracks';
    }

    public function description(): ?string
    {
        return 'Manage learning tracks and courses';
    }

    public function query(): iterable
    {
        return [
            'tracks' => Track::query()
                ->with(['section', 'instructor'])
                ->withCount('modules')
                ->orderBy('sort_order')
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Create Track')
                ->icon('plus')
                ->route('platform.track.create'),
        ];
    }

    public function layout(): iterable
    {
        $table = new class('tracks') extends Table
        {
            protected $target = 'tracks';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('title', 'Title')->sort(),
                    TD::make('slug', 'Slug'),
                    TD::make('section.title', 'Section')->sort(),
                    TD::make('kind', 'Kind')->width('120px'),
                    TD::make('level', 'Level')->width('100px'),
                    TD::make('status', 'Status')->width('120px')->render(function (Track $track) {
                        $colors = [
                            'draft' => 'secondary',
                            'published' => 'success',
                            'archived' => 'warning',
                        ];
                        $color = $colors[$track->status] ?? 'secondary';

                        return '<span class="badge badge-'.$color.'">'.ucfirst($track->status).'</span>';
                    }),
                    TD::make('is_free', 'Free')->width('60px')->render(function (Track $track) {
                        return $track->is_free
                        ? '<span class="badge badge-success">Yes</span>'
                        : '<span class="badge badge-info">'.$track->price / 100 .' '.$track->currency.'</span>';
                    }),
                    TD::make('sort_order', 'Order')->sort()->width('80px'),
                    TD::make('modules_count', 'Modules')->sort()->width('80px'),
                    TD::make('created_at', 'Created')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (Track $track) {
                        return Link::make('Edit')
                            ->route('platform.track.edit', $track->id)
                            ->icon('pencil')
                            ->class('btn btn-sm btn-outline-primary me-1')
                            ->toHtml().
                        Link::make('Delete')
                            ->route('platform.track.destroy', $track->id)
                            ->icon('trash')
                            ->class('btn btn-sm btn-outline-danger')
                            ->confirm('Are you sure you want to delete this track?')
                            ->toHtml();
                    }),
                ];
            }
        };
        $table->title('Learning Tracks');

        return [$table];
    }
}
