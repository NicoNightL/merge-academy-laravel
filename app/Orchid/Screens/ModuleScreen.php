<?php

namespace App\Orchid\Screens;

use App\Models\Catalog\Module;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class ModuleScreen extends Screen
{
    public function name(): ?string
    {
        return 'Modules';
    }

    public function description(): ?string
    {
        return 'Manage course modules';
    }

    public function query(): iterable
    {
        return [
            'modules' => Module::query()
                ->with(['track', 'lessons'])
                ->withCount('lessons')
                ->orderBy('sort_order')
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Create Module')
                ->icon('plus')
                ->route('platform.module.create'),
        ];
    }

    public function layout(): iterable
    {
        $table = new class('modules') extends Table
        {
            protected $target = 'modules';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('title', 'Title')->sort(),
                    TD::make('track.title', 'Track')->sort(),
                    TD::make('sort_order', 'Order')->sort()->width('80px'),
                    TD::make('status', 'Status')->width('120px')->render(function (Module $module) {
                        $colors = [
                            'draft' => 'secondary',
                            'published' => 'success',
                            'archived' => 'warning',
                        ];
                        $color = $colors[$module->status] ?? 'secondary';

                        return '<span class="badge badge-'.$color.'">'.ucfirst($module->status).'</span>';
                    }),
                    TD::make('lessons_count', 'Lessons')->sort()->width('80px'),
                    TD::make('available_at', 'Available At')->width('180px'),
                    TD::make('created_at', 'Created')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (Module $module) {
                        return Link::make('Edit')
                            ->route('platform.module.edit', $module->id)
                            ->icon('pencil')
                            ->class('btn btn-sm btn-outline-primary me-1')
                            ->toHtml().
                        Link::make('Delete')
                            ->route('platform.module.destroy', $module->id)
                            ->icon('trash')
                            ->class('btn btn-sm btn-outline-danger')
                            ->confirm('Are you sure you want to delete this module?')
                            ->toHtml();
                    }),
                ];
            }
        };
        $table->title('Modules');

        return [$table];
    }
}
