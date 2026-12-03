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

class CodeTaskEditScreen extends Screen
{
    public $codeTask;

    public function name(): ?string
    {
        return 'Edit Code Task: '.($this->codeTask->title ?? '');
    }

    public function description(): ?string
    {
        return 'Update code task details';
    }

    public function query(CodeTask $codeTask): iterable
    {
        $this->codeTask = $codeTask;

        return [
            'code_task' => $codeTask,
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
                            ->required()
                            ->value($this->codeTask->lesson_id),

                        Input::make('code_task.title')
                            ->title('Title')
                            ->placeholder('Enter task title')
                            ->required()
                            ->value($this->codeTask->title),

                        TextArea::make('code_task.description')
                            ->title('Description')
                            ->placeholder('Task description with requirements')
                            ->rows(4)
                            ->value($this->codeTask->description),

                        Select::make('code_task.language_id')
                            ->title('Programming Language')
                            ->fromModel(Judge0Language::where('is_active', true)->orderBy('name')->get(), 'name')
                            ->required()
                            ->value($this->codeTask->language_id),

                        TextArea::make('code_task.initial_code')
                            ->title('Initial Code')
                            ->placeholder('// Starter code for students')
                            ->rows(10)
                            ->value($this->codeTask->initial_code),

                        TextArea::make('code_task.solution_code')
                            ->title('Solution Code (Reference)')
                            ->placeholder('// Reference solution')
                            ->rows(10)
                            ->value($this->codeTask->solution_code),

                        Number::make('code_task.time_limit')
                            ->title('Time Limit (seconds)')
                            ->min(1)
                            ->max(30)
                            ->value($this->codeTask->time_limit ?? 2),

                        Number::make('code_task.memory_limit')
                            ->title('Memory Limit (MB)')
                            ->min(16)
                            ->max(512)
                            ->value($this->codeTask->memory_limit ?? 128),

                        Number::make('code_task.points')
                            ->title('Points')
                            ->min(0)
                            ->value($this->codeTask->points ?? 10),

                        Switcher::make('code_task.is_active')
                            ->title('Active')
                            ->sendTrueOrFalse()
                            ->value($this->codeTask->is_active),
                    ];
                }
            },
        ];
    }

    public function asyncEdit(Request $request)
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

        $this->codeTask->update($validated['code_task']);

        return redirect()->route('platform.code-tasks')->with('success', 'Code task updated successfully');
    }
}
