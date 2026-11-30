<?php

namespace App\Orchid\Screens;

use App\Models\Learning\CodeTask;
use App\Models\Learning\Lesson;
use App\Models\Catalog\Judge0Language;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Illuminate\Http\Request;

class CodeTaskCreateScreen extends Screen
{
    public function name(): ?string
    {
        return 'Create Code Task';
    }

    public function description(): ?string
    {
        return 'Create a new code programming task';
    }

    public function query(): iterable
    {
        return [
            'lessons' => Lesson::where('type', 'code_task')->where('status', 'published')->with('module.track')->get()->mapWithKeys(function ($lesson) {
                return [$lesson->id => $lesson->module->track->title . ' / ' . $lesson->module->title . ' / ' . $lesson->title];
            }),
            'languages' => Judge0Language::where('is_active', true)->orderBy('sort_order')->get(['id', 'name', 'slug']),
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
            Rows::make([
                Select::make('code_task.lesson_id')
                    ->title('Lesson')
                    ->fromModel(Lesson::where('type', 'code_task')->where('status', 'published')->with('module.track')->get()->mapWithKeys(function ($lesson) {
                        return [$lesson->id => $lesson->module->track->title . ' / ' . $lesson->module->title . ' / ' . $lesson->title];
                    }))
                    ->required(),

                TextArea::make('code_task.description')
                    ->title('Task Description')
                    ->placeholder('Describe the problem to solve')
                    ->rows(4)
                    ->required(),

                TextArea::make('code_task.starter_code')
                    ->title('Starter Code (Default)')
                    ->placeholder('// Write your solution here')
                    ->rows(10),

                TextArea::make('code_task.solution_code')
                    ->title('Solution Code (Reference)')
                    ->placeholder('// Reference solution')
                    ->rows(10),

                Number::make('code_task.time_limit')
                    ->title('Time Limit (seconds)')
                    ->min(1)
                    ->max(300)
                    ->value(2),

                Number::make('code_task.memory_limit')
                    ->title('Memory Limit (MB)')
                    ->min(16)
                    ->max(1024)
                    ->value(256),

                Number::make('code_task.max_code_length')
                    ->title('Max Code Length')
                    ->min(0)
                    ->value(10000),

                TextArea::make('code_task.metadata')
                    ->title('Metadata (JSON)')
                    ->placeholder('{"difficulty": "medium", "tags": ["arrays", "sorting"]}')
                    ->rows(2),
            ]),
        ];
    }

    public function asyncCreate(Request $request)
    {
        $validated = $request->validate([
            'code_task.lesson_id' => 'required|exists:lessons,id',
            'code_task.description' => 'required|string',
            'code_task.starter_code' => 'nullable|string',
            'code_task.solution_code' => 'nullable|string',
            'code_task.time_limit' => 'required|integer|min:1|max:300',
            'code_task.memory_limit' => 'required|integer|min:16|max:1024',
            'code_task.max_code_length' => 'nullable|integer|min:0',
            'code_task.metadata' => 'nullable|string',
        ]);

        $data = $validated['code_task'];
        if (isset($data['metadata']) && is_string($data['metadata'])) {
            $data['metadata'] = json_decode($data['metadata'], true) ?? [];
        }

        $codeTask = CodeTask::create($data);

        return redirect()->route('platform.code-tasks')->with('success', 'Code task created successfully');
    }
}
