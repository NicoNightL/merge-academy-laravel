<?php

namespace App\Orchid\Screens;

use App\Models\Learning\CodeTask;
use App\Models\Learning\Lesson;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Screen;

class CodeTaskScreen extends Screen
{
    public function name(): ?string
    {
        return 'Code Tasks';
    }

    public function description(): ?string
    {
        return 'Manage code programming tasks';
    }

    public function query(): iterable
    {
        return [
            'codeTasks' => CodeTask::query()
                ->with(['lesson.module.track'])
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Create Code Task')
                ->icon('plus')
                ->route('platform.code-task.create'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Table::make('codeTasks')
                ->columns([
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('description', 'Description')->limit(80),
                    TD::make('lesson.title', 'Lesson')->sort(),
                    TD::make('time_limit', 'Time Limit (s)')->width('120px'),
                    TD::make('memory_limit', 'Memory (MB)')->width('100px'),
                    TD::make('created_at', 'Created')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (CodeTask $ct) {
                        return Link::make('Edit')
                            ->route('platform.code-task.edit', $ct->id)
                            ->icon('pencil')
                            ->class('btn btn-sm btn-outline-primary me-1')
                            ->toHtml() .
                               Link::make('Delete')
                            ->route('platform.code-task.destroy', $ct->id)
                            ->icon('trash')
                            ->class('btn btn-sm btn-outline-danger')
                            ->confirm('Are you sure you want to delete this code task?')
                            ->toHtml();
                    }),
                ]),
        ];
    }
}
