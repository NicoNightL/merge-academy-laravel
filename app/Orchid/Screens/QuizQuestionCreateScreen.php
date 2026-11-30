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

class QuizQuestionCreateScreen extends Screen
{
    public function name(): ?string
    {
        return 'Create Quiz Question';
    }

    public function description(): ?string
    {
        return 'Create a new quiz question';
    }

    public function query(): iterable
    {
        return [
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
                    ->required(),

                TextArea::make('question.question')
                    ->title('Question')
                    ->placeholder('Enter the question')
                    ->rows(3)
                    ->required(),

                Select::make('question.type')
                    ->title('Question Type')
                    ->options([
                        'single' => 'Single Choice',
                        'multiple' => 'Multiple Choice',
                        'true_false' => 'True/False',
                    ])
                    ->required()
                    ->value('single'),

                TextArea::make('question.explanation')
                    ->title('Explanation')
                    ->placeholder('Explanation shown after answering')
                    ->rows(2),

                Number::make('question.sort_order')
                    ->title('Sort Order')
                    ->min(0)
                    ->value(0),

                Number::make('question.score')
                    ->title('Score')
                    ->min(0)
                    ->value(10),

                TextArea::make('question.settings')
                    ->title('Settings (JSON)')
                    ->placeholder('{"shuffle_options": true}')
                    ->rows(2),
            ]),
        ];
    }

    public function asyncCreate(Request $request)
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

        QuizQuestion::create($data);

        return redirect()->route('platform.quiz-questions')->with('success', 'Question created successfully');
    }
}
