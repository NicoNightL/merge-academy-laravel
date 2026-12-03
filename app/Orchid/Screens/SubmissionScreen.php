<?php

namespace App\Orchid\Screens;

use App\Models\Learning\Submission;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class SubmissionScreen extends Screen
{
    public function name(): ?string
    {
        return 'Code Submissions';
    }

    public function description(): ?string
    {
        return 'View and manage code submissions';
    }

    public function query(): iterable
    {
        return [
            'submissions' => Submission::query()
                ->with(['user', 'lesson', 'codeTask'])
                ->latest()
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable {}

    public function layout(): iterable
    {
        $table = new class('submissions') extends Table
        {
            protected $target = 'submissions';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('user.name', 'Student')->sort(),
                    TD::make('lesson.title', 'Lesson')->sort(),
                    TD::make('status', 'Status')->width('150px')->render(function (Submission $s) {
                        $colors = [
                            'pending' => 'secondary',
                            'running' => 'info',
                            'completed' => 'success',
                            'failed' => 'danger',
                            'error' => 'danger',
                            'timeout' => 'warning',
                            'memory_limit' => 'warning',
                            'compilation_error' => 'danger',
                        ];
                        $color = $colors[$s->status] ?? 'secondary';

                        return '<span class="badge badge-'.$color.'">'.ucfirst(str_replace('_', ' ', $s->status)).'</span>';
                    }),
                    TD::make('score', 'Score')->width('80px')->render(function (Submission $s) {
                        return $s->score !== null ? $s->score.'%' : '-';
                    }),
                    TD::make('execution_time', 'Time (ms)')->width('100px'),
                    TD::make('memory_used', 'Memory (MB)')->width('100px'),
                    TD::make('created_at', 'Submitted')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (Submission $s) {
                        return Link::make('View')
                            ->route('platform.submission.view', $s->id)
                            ->icon('eye')
                            ->class('btn btn-sm btn-outline-primary')
                            ->toHtml();
                    }),
                ];
            }
        };
        $table->title('Code Submissions');

        return [$table];
    }
}
