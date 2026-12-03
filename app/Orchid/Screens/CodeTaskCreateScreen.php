<?php

namespace App\Orchid\Screens;

use App\Models\Catalog\Judge0Language;
use App\Models\Learning\CodeTask;
use App\Models\Learning\Lesson;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;

class CodeTaskCreateScreen extends Screen
{
    public function name(): ?string
    {
        return 'Create Code Task';
    }

    public function description(): ?string
    {
        return 'Create a new code task for a lesson';
    }

    public function query(): iterable
    {
        return [
            'lessons' => Lesson::where('type', 'code_task')->orderBy('title')->get(['id', 'title']),
            'languages' => Judge0Language::where('is_active', true)->orderBy('name')->get(['id', 'name', 'version']),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Back to Code Tasks')
                ->icon('arrow-left')
                ->route('platform.code-tasks')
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
                        Select::make('code_task.lesson_id')
                            ->title('Lesson')
                            ->fromModel(Lesson::where('type', 'code_task')->orderBy('title')->get(), 'title')
                            ->required(),

                        Input::make('code_task.title')
                            ->title('Title')
                            ->placeholder('Enter task title')
                            ->required(),

                        TextArea::make('code_task.description')
                            ->title('Description')
                            ->placeholder('Task description with requirements')
                            ->rows(4),

                        Select::make('code_task.language_id')
                            ->title('Programming Language')
                            ->fromModel(Judge0Language::where('is_active', true)->orderBy('name')->get(), 'name')
                            ->required(),

                        TextArea::make('code_task.initial_code')
                            ->title('Initial Code')
                            ->placeholder('// Starter code for students')
                            ->rows(10),

                        TextArea::make('code_task.solution_code')
                            ->title('Solution Code (Reference)')
                            ->placeholder('// Reference solution')
                            ->rows(10),

                        Number::make('code_task.time_limit')
                            ->title('Time Limit (seconds)')
                            ->min(1)
                            ->max(30)
                            ->value(2),

                        Number::make('code_task.memory_limit')
                            ->title('Memory Limit (MB)')
                            ->min(16)
                            ->max(512)
                            ->value(128),

                        Number::make('code_task.points')
                            ->title('Points')
                            ->min(0)
                            ->value(10),

                        Switcher::make('code_task.is_active')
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
            'code_task.lesson_id' => 'required|exists:lessons,id',
            'code_task.title' => 'required|string|max:255',
            'code_task.description' => 'nullable|string',
            'code_task.language_id' => 'required|exists:judge0_languages,id',
            'code_task.initial_code' => 'nullable|string',
            'code_task.solution_code' => 'nullable|string',
            'code_task.time_limit' => 'required|integer|min:1|max:30',
            'code_task.memory_limit' => 'required|integer|min:16|max:512',
            'code_task.points' => 'required|integer|min:0',
            'code_task.is_active' => 'nullable|boolean',
        ]);

        CodeTask::create($validated['code_task']);

        return redirect()->route('platform.code-tasks')->with('success', 'Code task created successfully');
    }
}
