<?php

namespace App\Orchid\Screens\QuizQuestion;

use App\Models\Learning\QuizQuestion;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class QuizQuestionListScreen extends BaseListScreen
{
    protected string $defaultSort = 'id';
    protected string $defaultSortDirection = 'desc';

    protected array $filterableColumns = [
        'lesson_id' => ['type' => 'select'],
        'type' => ['type' => 'select'],
    ];

    protected array $searchableColumns = ['question', 'explanation'];

    public function name(): ?string
    {
        return 'Quiz Questions';
    }

    public function description(): ?string
    {
        return 'Manage quiz questions';
    }

    protected function getResourceName(): string
    {
        return 'quiz-questions';
    }

    protected function getResourceTitle(): string
    {
        return 'Quiz Questions';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-question-circle';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return QuizQuestion::query()
            ->with(['lesson.module.track'])
            ->orderBy('id', 'desc');
    }

    protected function getFilters(): iterable
    {
        return [
            Select::make('type')
                ->title('Question Type')
                ->options([
                    '' => 'All',
                    'single_choice' => 'Single Choice',
                    'multiple_choice' => 'Multiple Choice',
                    'true_false' => 'True/False',
                    'short_answer' => 'Short Answer',
                ])
                ->empty('All Types')
                ->class('w-100'),
        ];
    }

    protected function getTableColumns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('60px')->sort(),
            TD::make('question', 'Question')->sort()->render(function (QuizQuestion $q) {
                $typeLabels = [
                    'single_choice' => '<span class="badge badge-primary">Single</span>',
                    'multiple_choice' => '<span class="badge badge-info">Multiple</span>',
                    'true_false' => '<span class="badge badge-warning">True/False</span>',
                    'short_answer' => '<span class="badge badge-secondary">Short</span>',
                ];
                $text = strlen($q->question) > 80 ? substr($q->question, 0, 80).'...' : $q->question;
                return '<strong>'.$text.'</strong><br><small class="text-muted">'.
                    ($typeLabels[$q->type] ?? $q->type).'</small>';
            }),
            TD::make('lesson.title', 'Lesson')->width('180px')->sort()->render(function (QuizQuestion $q) {
                return $q->lesson
                    ? '<small>'.$q->lesson->title.' <span class="text-muted">('.($q->lesson->module ? $q->lesson->module->title : '').')</span></small>'
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('type', 'Type')->width('120px')->sort()->render(function (QuizQuestion $q) {
                $labels = [
                    'single_choice' => 'Single Choice',
                    'multiple_choice' => 'Multiple Choice',
                    'true_false' => 'True/False',
                    'short_answer' => 'Short Answer',
                ];
                return $labels[$q->type] ?? $q->type;
            }),
            TD::make('points', 'Points')->width('70px')->sort()->render(function (QuizQuestion $q) {
                return '<span class="fw-bold text-primary">'.$q->points.'</span>';
            }),
            TD::make('order', 'Order')->width('70px')->sort()->render(function (QuizQuestion $q) {
                return '<input type="number" class="form-control form-control-sm text-center" value="'.$q->order.'" style="width:60px;">';
            }),
            TD::make('created_at', 'Created')->width('120px')->sort()->render(function (QuizQuestion $q) {
                return (q->created_at ? q->created_at->format('d M Y') : '<span class="text-muted">—</span>');
            }),
            TD::make('actions', 'Actions')->width('130px')->render(function (QuizQuestion $q) {
                return Link::make('View')
                    ->route('platform.quiz-question.view', $q->id)
                    ->icon('eye')
                    ->class('btn btn-sm btn-outline-primary me-1')
                    ->toHtml().
                Link::make('Edit')
                    ->route('platform.quiz-question.edit', $q->id)
                    ->icon('pencil')
                    ->class('btn btn-sm btn-outline-secondary me-1')
                    ->toHtml().
                Link::make('Delete')
                    ->route('platform.quiz-question.destroy', $q->id)
                    ->icon('trash')
                    ->class('btn btn-sm btn-outline-danger')
                    ->confirm('Delete this question?')
                    ->method('POST')
                    ->toHtml();
            }),
        ];
    }
}
