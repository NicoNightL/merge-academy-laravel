<?php

namespace App\Orchid\Screens;

use App\Models\Learning\QuizQuestion;
use App\Models\Learning\Lesson;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Illuminate\Http\Request;

class QuizQuestionEditScreen extends Screen
{
    public $question;

    public function name(): ?string
    {
        return 'Edit Question: ' . (Str::limit($this->question->question ?? '', 50));
    }

    public function description(): ?string
    {
        return 'Update quiz question';
    }

    public function query(QuizQuestion $question): iterable
    {
        $this->question = $question;
        return [
            'question' => $question,
            'lessons' => Lesson::where('type', 'quiz')->where('status', 'published')->with('module.track')->get()->mapWithKeys(function ($lesson) {
                return [$lesson->id => $lesson->module->track->title . ' / ' . $lesson->module->title . ' / ' . $lesson->title];
            }),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Back to Questions')
                ->icon('arrow-left')
                ->route('platform.quiz-questions')
                ->method('redirect'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Rows::make([
                Select::make('question.lesson_id')
                    ->title('Lesson')
                    ->fromModel(Lesson::where('type', 'quiz')->where('status', 'published')->with('module.track')->get()->mapWithKeys(function ($lesson) {
                        return [$lesson->id => $lesson->module->track->title . ' / ' . $lesson->module->title . ' / ' . $lesson->title];
                    }))
                    ->required()
                    ->value($this->question->lesson_id),

                TextArea::make('question.question')
                    ->title('Question')
                    ->placeholder('Enter the question')
                    ->rows(3)
                    ->required()
                    ->value($this->question->question),

                Select::make('question.type')
                    ->title('Question Type')
                    ->options([
                        'single' => 'Single Choice',
                        'multiple' => 'Multiple Choice',
                        'true_false' => 'True/False',
                    ])
                    ->required()
                    ->value($this->question->type),

                TextArea::make('question.explanation')
                    ->title('Explanation')
                    ->placeholder('Explanation shown after answering')
                    ->rows(2)
                    ->value($this->question->explanation),

                Number::make('question.sort_order')
                    ->title('Sort Order')
                    ->min(0)
                    ->value($this->question->sort_order),

                Number::make('question.score')
                    ->title('Score')
                    ->min(0)
                    ->value($this->question->score),

                TextArea::make('question.settings')
                    ->title('Settings (JSON)')
                    ->placeholder('{"shuffle_options": true}')
                    ->rows(2)
                    ->value(is_array($this->question->settings) ? json_encode($this->question->settings, JSON_PRETTY_PRINT) : ($this->question->settings ?? '')),
            ]),
        ];
    }

    public function asyncUpdate(Request $request, QuizQuestion $question)
    {
        $validated = $request->validate([
            'question.lesson_id' => 'required|exists:lessons,id',
            'question.question' => 'required|string',
            'question.type' => 'required|in:single,multiple,true_false',
            'question.explanation' => 'nullable|string',
            'question.sort_order' => 'nullable|integer|min:0',
            'question.score' => 'nullable|integer|min:0',
            'question.settings' => 'nullable|string',
        ]);

        $data = $validated['question'];
        if (isset($data['settings']) && is_string($data['settings'])) {
            $data['settings'] = json_decode($data['settings'], true) ?? [];
        }

        $question->update($data);

        return redirect()->route('platform.quiz-questions')->with('success', 'Question updated successfully');
    }
}
