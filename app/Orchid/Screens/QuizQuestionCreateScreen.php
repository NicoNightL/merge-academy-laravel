<?php

namespace App\Orchid\Screens;

use App\Models\Learning\Lesson;
use App\Models\Learning\QuizQuestion;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;

class QuizQuestionCreateScreen extends Screen
{
    public function name(): ?string
    {
        return 'Create Quiz Question';
    }

    public function description(): ?string
    {
        return 'Create a new quiz question for a lesson';
    }

    public function query(): iterable
    {
        return [
            'lessons' => Lesson::where('type', 'quiz')->orderBy('title')->get(['id', 'title']),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Back to Quiz Questions')
                ->icon('arrow-left')
                ->route('platform.quiz-questions')
                ->method('redirect'),
        ];
    }

    public function layout(): iterable
    {
        return [
            new class extends Rows
            {
                public function fields(): iterable
                {
                    return [
                        Select::make('quiz_question.lesson_id')
                            ->title('Lesson')
                            ->fromModel(Lesson::where('type', 'quiz')->orderBy('title')->get(), 'title')
                            ->required(),

                        TextArea::make('quiz_question.question')
                            ->title('Question')
                            ->placeholder('Enter the question text')
                            ->required()
                            ->rows(3),

                        TextArea::make('quiz_question.options')
                            ->title('Options (JSON)')
                            ->placeholder('[{"text": "Option A", "is_correct": true}, {"text": "Option B", "is_correct": false}]')
                            ->required()
                            ->rows(5)
                            ->help('Array of options with text and is_correct boolean'),

                        Select::make('quiz_question.type')
                            ->title('Question Type')
                            ->options([
                                'single' => 'Single Choice',
                                'multiple' => 'Multiple Choice',
                            ])
                            ->required()
                            ->value('single'),

                        Number::make('quiz_question.points')
                            ->title('Points')
                            ->min(0)
                            ->value(1),

                        Number::make('quiz_question.sort_order')
                            ->title('Sort Order')
                            ->min(0)
                            ->value(0),

                        Switcher::make('quiz_question.is_active')
                            ->title('Active')
                            ->sendTrueOrFalse()
                            ->value(true),
                    ];
                }
            },
        ];
    }

    public function asyncCreate(Request $request)
    {
        $validated = $request->validate([
            'quiz_question.lesson_id' => 'required|exists:lessons,id',
            'quiz_question.question' => 'required|string',
            'quiz_question.options' => 'required|json',
            'quiz_question.type' => 'required|in:single,multiple',
            'quiz_question.points' => 'required|integer|min:0',
            'quiz_question.sort_order' => 'nullable|integer|min:0',
            'quiz_question.is_active' => 'nullable|boolean',
        ]);

        QuizQuestion::create($validated['quiz_question']);

        return redirect()->route('platform.quiz-questions')->with('success', 'Quiz question created successfully');
    }
}
