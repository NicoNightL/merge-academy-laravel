<?php

namespace App\Orchid\Screens\CodeTask;

use App\Models\Learning\CodeTask;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class CodeTaskListScreen extends BaseListScreen
{
    protected string $defaultSort = 'id';
    protected string $defaultSortDirection = 'desc';

    protected array $filterableColumns = [
        'lesson_id' => ['type' => 'select'],
        'language' => ['type' => 'select'],
    ];

    protected array $searchableColumns = ['title', 'description'];

    public function name(): ?string
    {
        return 'Code Tasks';
    }

    public function description(): ?string
    {
        return 'Manage code tasks and challenges';
    }

    protected function getResourceName(): string
    {
        return 'code-tasks';
    }

    protected function getResourceTitle(): string
    {
        return 'Code Tasks';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-code';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return CodeTask::query()
            ->with(['lesson.module.track'])
            ->orderBy('id', 'desc');
    }

    protected function getFilters(): iterable
    {
        return [
            Select::make('language')
                ->title('Language')
                ->options([
                    '' => 'All',
                    'javascript' => 'JavaScript',
                    'typescript' => 'TypeScript',
                    'python' => 'Python',
                    'php' => 'PHP',
                    'go' => 'Go',
                    'rust' => 'Rust',
                    'java' => 'Java',
                    'cpp' => 'C++',
                ])
                ->empty('All Languages')
                ->class('w-100'),
        ];
    }

    protected function getTableColumns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('60px')->sort(),
            TD::make('title', 'Title')->sort()->render(function (CodeTask $task) {
                $text = strlen($task->title) > 60 ? substr($task->title, 0, 60).'...' : $task->title;
                return '<strong>'.$text.'</strong><br><small class="text-muted">'.
                    $task->language.' | Difficulty: '.$task->difficulty.'/5'.'</small>';
            }),
            TD::make('lesson.title', 'Lesson')->width('180px')->sort()->render(function (CodeTask $task) {
                return $task->lesson
                    ? '<small>'.$task->lesson->title.' <span class="text-muted">('.($task->lesson->module ? $task->lesson->module->title : '').')</span></small>'
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('language', 'Language')->width('100px')->sort()->render(function (CodeTask $task) {
                return '<span class="badge badge-info">'.$task->language.'</span>';
            }),
            TD::make('difficulty', 'Difficulty')->width('80px')->sort()->render(function (CodeTask $task) {
                $colors = ['secondary', 'success', 'info', 'warning', 'danger'];
                $color = $colors[$task->difficulty - 1] ?? 'secondary';
                return '<span class="badge badge-'.$color.'">'.str_repeat('★', $task->difficulty).str_repeat('☆', 5 - $task->difficulty).'</span>';
            }),
            TD::make('time_limit', 'Time Limit')->width('90px')->sort()->render(function (CodeTask $task) {
                return $task->time_limit ? $task->time_limit.' sec' : '<span class="text-muted">—</span>';
            }),
            TD::make('memory_limit', 'Memory')->width('80px')->sort()->render(function (CodeTask $task) {
                return $task->memory_limit ? $task->memory_limit.' MB' : '<span class="text-muted">—</span>';
            }),
            TD::make('created_at', 'Created')->width('120px')->sort()->render(function (CodeTask $task) {
                return (task->created_at ? task->created_at->format('d M Y') : '<span class="text-muted">—</span>');
            }),
            TD::make('actions', 'Actions')->width('130px')->render(function (CodeTask $task) {
                return Link::make('View')
                    ->route('platform.code-task.view', $task->id)
                    ->icon('eye')
                    ->class('btn btn-sm btn-outline-primary me-1')
                    ->toHtml().
                Link::make('Edit')
                    ->route('platform.code-task.edit', $task->id)
                    ->icon('pencil')
                    ->class('btn btn-sm btn-outline-secondary me-1')
                    ->toHtml().
                Link::make('Delete')
                    ->route('platform.code-task.destroy', $task->id)
                    ->icon('trash')
                    ->class('btn btn-sm btn-outline-danger')
                    ->confirm('Delete this code task?')
                    ->method('POST')
                    ->toHtml();
            }),
        ];
    }
}
