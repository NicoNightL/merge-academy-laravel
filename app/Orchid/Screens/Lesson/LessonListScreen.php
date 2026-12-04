<?php

namespace App\Orchid\Screens\Lesson;

use App\Models\Learning\Lesson;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class LessonListScreen extends BaseListScreen
{
    protected string $defaultSort = 'sort_order';
    protected string $defaultSortDirection = 'asc';

    protected array $filterableColumns = [
        'type' => ['type' => 'select'],
        'is_published' => ['type' => 'boolean'],
        'is_free' => ['type' => 'boolean'],
    ];

    protected array $searchableColumns = ['title', 'slug', 'description'];

    public function name(): ?string
    {
        return 'Lessons';
    }

    public function description(): ?string
    {
        return 'Manage course lessons';
    }

    protected function getResourceName(): string
    {
        return 'lessons';
    }

    protected function getResourceTitle(): string
    {
        return 'Lessons';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-book-open';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Lesson::query()
            ->with(['module.track', 'module'])
            ->withCount('quizQuestions');
    }

    protected function getFilters(): iterable
    {
        return [
            Select::make('type')
                ->title('Type')
                ->options([
                    '' => 'All',
                    'video' => 'Video',
                    'text' => 'Text',
                    'quiz' => 'Quiz',
                    'code_task' => 'Code Task',
                    'assignment' => 'Assignment',
                ])
                ->empty('All Types')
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
            TD::make('title', 'Title')->sort()->render(function (Lesson $lesson) {
                $badges = [];
                if ($lesson->is_published) $badges[] = '<span class="badge badge-success me-1">Published</span>';
                else $badges[] = '<span class="badge badge-secondary me-1">Draft</span>';
                if ($lesson->is_free) $badges[] = '<span class="badge badge-info me-1">Free</span>';
                $typeLabels = [
                    'video' => '<i class="fas fa-play-circle text-primary me-1"></i>Video',
                    'text' => '<i class="fas fa-file-alt text-info me-1"></i>Text',
                    'quiz' => '<i class="fas fa-question-circle text-warning me-1"></i>Quiz',
                    'code_task' => '<i class="fas fa-code text-danger me-1"></i>Code Task',
                    'assignment' => '<i class="fas fa-tasks text-secondary me-1"></i>Assignment',
                ];
                return '<strong>'.$lesson->title.'</strong><br><small class="text-muted">'.
                    ($typeLabels[$lesson->type] ?? $lesson->type).'</small><br>'.
                    implode(' ', $badges);
            }),
            TD::make('module.track.title', 'Track')->width('150px')->sort()->render(function (Lesson $lesson) {
                return $lesson->module && $lesson->module->track
                    ? '<small>'.$lesson->module->track->title.'</small>'
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('module.title', 'Module')->width('150px')->sort()->render(function (Lesson $lesson) {
                return $lesson->module
                    ? '<small>'.$lesson->module->title.'</small>'
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('type', 'Type')->width('120px')->sort()->render(function (Lesson $lesson) {
                $labels = [
                    'video' => '<i class="fas fa-play-circle text-primary"></i> Video',
                    'text' => '<i class="fas fa-file-alt text-info"></i> Text',
                    'quiz' => '<i class="fas fa-question-circle text-warning"></i> Quiz',
                    'code_task' => '<i class="fas fa-code text-danger"></i> Code Task',
                    'assignment' => '<i class="fas fa-tasks text-secondary"></i> Assignment',
                ];
                return $labels[$lesson->type] ?? $lesson->type;
            }),
            TD::make('duration_minutes', 'Duration')->width('90px')->sort()->render(function (Lesson $lesson) {
                return $lesson->duration_minutes ? $lesson->duration_minutes.' min' : '<span class="text-muted">—</span>';
            }),
            TD::make('quiz_questions_count', 'Questions')->width('80px')->sort()->render(function (Lesson $lesson) {
                return $lesson->quiz_questions_count > 0
                    ? '<span class="fw-bold text-primary">'.$lesson->quiz_questions_count.'</span>'
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('sort_order', 'Order')->width('70px')->sort()->render(function (Lesson $lesson) {
                return '<input type="number" class="form-control form-control-sm text-center" value="'.$lesson->sort_order.'" style="width:60px;">';
            }),
            TD::make('is_published', 'Status')->width('90px')->sort()->render(function (Lesson $lesson) {
                return $lesson->is_published
                    ? '<span class="badge badge-success">Published</span>'
                    : '<span class="badge badge-secondary">Draft</span>';
            }),
            TD::make('created_at', 'Created')->width('120px')->sort()->render(function (Lesson $lesson) {
                return (lesson->created_at ? lesson->created_at->format('d M Y') : '<span class="text-muted">—</span>');
            }),
            TD::make('actions', 'Actions')->width('130px')->render(function (Lesson $lesson) {
                return Link::make('View')
                    ->route('platform.lesson.view', $lesson->id)
                    ->icon('eye')
                    ->class('btn btn-sm btn-outline-primary me-1')
                    ->toHtml().
                Link::make('Edit')
                    ->route('platform.lesson.edit', $lesson->id)
                    ->icon('pencil')
                    ->class('btn btn-sm btn-outline-secondary me-1')
                    ->toHtml().
                ($lesson->is_published
                    ? Link::make('Unpublish')
                        ->route('platform.lesson.unpublish', $lesson->id)
                        ->icon('toggle-off')
                        ->class('btn btn-sm btn-outline-warning')
                        ->confirm('Unpublish this lesson?')
                        ->method('POST')
                        ->toHtml()
                    : Link::make('Publish')
                        ->route('platform.lesson.publish', $lesson->id)
                        ->icon('toggle-on')
                        ->class('btn btn-sm btn-outline-success')
                        ->confirm('Publish this lesson?')
                        ->method('POST')
                        ->toHtml()
                );
            }),
        ];
    }
}
