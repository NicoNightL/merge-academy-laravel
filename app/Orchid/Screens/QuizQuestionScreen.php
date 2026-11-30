<?php

namespace App\Orchid\Screens;

use App\Models\Learning\QuizQuestion;
use App\Models\Learning\Lesson;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Screen;

class QuizQuestionScreen extends Screen
{
    public function name(): ?string
    {
        return 'Quiz Questions';
    }

    public function description(): ?string
    {
        return 'Manage quiz questions';
    }

    public function query(): iterable
    {
        return [
            'questions' => QuizQuestion::query()
                ->with(['lesson.module.track'])
                ->orderBy('sort_order')
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Create Question')
                ->icon('plus')
                ->route('platform.quiz-question.create'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Table::make('questions')
                ->columns([
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('question', 'Question')->limit(80),
                    TD::make('lesson.title', 'Lesson')->sort(),
                    TD::make('type', 'Type')->width('120px')->render(function (QuizQuestion $q) {
                        return ucfirst(str_replace('_', ' ', $q->type));
                    }),
                    TD::make('score', 'Score')->width('80px'),
                    TD::make('sort_order', 'Order')->sort()->width('80px'),
                    TD::make('created_at', 'Created')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (QuizQuestion $q) {
                        return Link::make('Edit')
                            ->route('platform.quiz-question.edit', $q->id)
                            ->icon('pencil')
                            ->class('btn btn-sm btn-outline-primary me-1')
                            ->toHtml() .
                               Link::make('Delete')
                            ->route('platform.quiz-question.destroy', $q->id)
                            ->icon('trash')
                            ->class('btn btn-sm btn-outline-danger')
                            ->confirm('Are you sure you want to delete this question?')
                            ->toHtml();
                    }),
                ]),
        ];
    }
}
