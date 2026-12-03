<?php

namespace App\Orchid\Screens;

use App\Models\Catalog\Section;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class SectionScreen extends Screen
{
    public function name(): ?string
    {
        return 'Creative Sections';
    }

    public function description(): ?string
    {
        return 'Manage creative sections for tracks';
    }

    public function query(): iterable
    {
        return [
            'sections' => Section::query()
                ->withCount('tracks')
                ->orderBy('sort_order')
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Create Section')
                ->icon('plus')
                ->route('platform.section.create'),
        ];
    }

    public function layout(): iterable
    {
        $table = new class('sections') extends Table
        {
            protected $target = 'sections';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('title', 'Title')->sort(),
                    TD::make('slug', 'Slug'),
                    TD::make('icon', 'Icon')->width('80px'),
                    TD::make('color', 'Color')->width('80px')->render(function (Section $section) {
                        return '<span style="display:inline-block;width:24px;height:24px;border-radius:4px;background:'.$section->color.'"></span> '.$section->color;
                    }),
                    TD::make('sort_order', 'Order')->sort()->width('80px'),
                    TD::make('is_active', 'Active')->width('80px')->render(function (Section $section) {
                        return $section->is_active
                        ? '<span class="badge badge-success">Yes</span>'
                        : '<span class="badge badge-secondary">No</span>';
                    }),
                    TD::make('tracks_count', 'Tracks')->sort()->width('80px'),
                    TD::make('created_at', 'Created')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (Section $section) {
                        return Link::make('Edit')
                            ->route('platform.section.edit', $section->id)
                            ->icon('pencil')
                            ->class('btn btn-sm btn-outline-primary me-1')
                            ->toHtml().
                        Link::make('Delete')
                            ->route('platform.section.destroy', $section->id)
                            ->icon('trash')
                            ->class('btn btn-sm btn-outline-danger')
                            ->confirm('Are you sure you want to delete this section?')
                            ->toHtml();
                    }),
                ];
            }
        };
        $table->title('Creative Sections');

        return [$table];
    }
}
