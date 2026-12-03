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

class QuizQuestionEditScreen extends Screen
{
    public $quizQuestion;

    public function name(): ?string
    {
        return 'Edit Quiz Question: '.($this->quizQuestion->question ?? '');
    }

    public function description(): ?string
    {
        return 'Update quiz question details';
    }

    public function query(QuizQuestion $quizQuestion): iterable
    {
        $this->quizQuestion = $quizQuestion;

        return [
            'quiz_question' => $quizQuestion,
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
                            ->required()
                            ->value($this->quizQuestion->lesson_id),

                        TextArea::make('quiz_question.question')
                            ->title('Question')
                            ->placeholder('Enter the question text')
                            ->required()
                            ->rows(3)
                            ->value($this->quizQuestion->question),

                        TextArea::make('quiz_question.options')
                            ->title('Options (JSON)')
                            ->placeholder('[{"text": "Option A", "is_correct": true}, {"text": "Option B", "is_correct": false}]')
                            ->required()
                            ->rows(5)
                            ->help('Array of options with text and is_correct boolean')
                            ->value($this->quizQuestion->options),

                        Select::make('quiz_question.type')
                            ->title('Question Type')
                            ->options([
                                'single' => 'Single Choice',
                                'multiple' => 'Multiple Choice',
                            ])
                            ->required()
                            ->value($this->quizQuestion->type),

                        Number::make('quiz_question.points')
                            ->title('Points')
                            ->min(0)
                            ->value($this->quizQuestion->points ?? 1),

                        Number::make('quiz_question.sort_order')
                            ->title('Sort Order')
                            ->min(0)
                            ->value($this->quizQuestion->sort_order ?? 0),

                        Switcher::make('quiz_question.is_active')
                            ->title('Active')
                            ->sendTrueOrFalse()
                            ->value($this->quizQuestion->is_active),
                    ];
                }
            },
        ];
    }

    public function asyncEdit(Request $request)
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

        $this->quizQuestion->update($validated['quiz_question']);

        return redirect()->route('platform.quiz-questions')->with('success', 'Quiz question updated successfully');
    }
}
