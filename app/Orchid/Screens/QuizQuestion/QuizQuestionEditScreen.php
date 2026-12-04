<?php

namespace App\Orchid\Screens\QuizQuestion;

use App\Models\Learning\QuizQuestion;
use App\Orchid\Screens\BaseEditScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Card;

class QuizQuestionEditScreen extends BaseEditScreen
{
    public function name(): ?string
    {
        return 'Edit Quiz Question';
    }

    public function description(): ?string
    {
        return 'Edit quiz question details';
    }

    protected function getResourceName(): string
    {
        return 'quiz-questions';
    }

    protected function getResourceRoute(): string
    {
        return 'platform.quiz-question';
    }

    protected function getModel(): string
    {
        return QuizQuestion::class;
    }

    protected function getTitleField(): string
    {
        return 'question';
    }

    protected function getIcon(): string
    {
        return 'fas fa-question-circle';
    }

    public function query(QuizQuestion $quizQuestion): iterable
    {
        return [
            'quiz_question' => $quizQuestion->load('lesson.module.track'),
        ];
    }

    protected function getFormFields(): iterable
    {
        return [
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Select::make('quiz_question.lesson_id')
                                ->title('Lesson')
                                ->options(\App\Models\Learning\Lesson::with('module.track')->get()->mapWithKeys(function($l) { return [$l->id => $l->title.' ('.($l->module?->title ?? '').')']; })->toArray())
                                ->empty('Select a lesson')
                                ->required()
                                ->help('Parent lesson'),

                            Select::make('quiz_question.type')
                                ->title('Question Type')
                                ->options([
                                    'single_choice' => 'Single Choice',
                                    'multiple_choice' => 'Multiple Choice',
                                    'true_false' => 'True/False',
                                    'short_answer' => 'Short Answer',
                                ])
                                ->empty('Select type')
                                ->required(),

                            Input::make('quiz_question.order')
                                ->title('Order')
                                ->type('number')
                                ->value(0)
                                ->help('Display order in lesson'),
                        ];
                    }
                },
                'Basic Information',
                'fas fa-info-circle'
            ),

            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            TextArea::make('quiz_question.question')
                                ->title('Question')
                                ->rows(4)
                                ->placeholder('Enter the question text...')
                                ->required(),

                            TextArea::make('quiz_question.explanation')
                                ->title('Explanation')
                                ->rows(3)
                                ->placeholder('Explanation shown after answer...'),

                            Input::make('quiz_question.points')
                                ->title('Points')
                                ->type('number')
                                ->min(1)
                                ->value(1)
                                ->help('Points awarded for correct answer'),
                        ];
                    }
                },
                'Content & Scoring',
                'fas fa-edit'
            ),

            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('quiz_question.config')
                                ->title('Config (JSON)')
                                ->placeholder('{"options": ["A", "B", "C"], "correct": 0}')
                                ->help('JSON config: options array and correct index/array'),
                        ];
                    }
                },
                'Configuration',
                'fas fa-cogs'
            ),
        ];
    }

    protected function validationRules(): array
    {
        $id = $this->getModelInstance()?->id;
        return [
            'quiz_question.lesson_id' => 'required|exists:lessons,id',
            'quiz_question.type' => 'required|in:single_choice,multiple_choice,true_false,short_answer',
            'quiz_question.question' => 'required|string',
            'quiz_question.explanation' => 'nullable|string',
            'quiz_question.points' => 'nullable|integer|min:1',
            'quiz_question.config' => 'nullable|json',
            'quiz_question.order' => 'nullable|integer|min:0',
        ];
    }
}
