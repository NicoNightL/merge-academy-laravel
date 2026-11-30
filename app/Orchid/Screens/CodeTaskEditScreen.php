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

class CodeTaskEditScreen extends Screen
{
    public $codeTask;

    public function name(): ?string
    {
        return 'Edit Code Task: ' . (Str::limit($this->codeTask->description ?? '', 50));
    }

    public function description(): ?string
    {
        return 'Update code programming task';
    }

    public function query(CodeTask $codeTask): iterable
    {
        $this->codeTask = $codeTask;
        return [
            'codeTask' => $codeTask->load('languages', 'tests'),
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
                    ->required()
                    ->value($this->codeTask->lesson_id),

                TextArea::make('code_task.description')
                    ->title('Task Description')
                    ->placeholder('Describe the problem to solve')
                    ->rows(4)
                    ->required()
                    ->value($this->codeTask->description),

                TextArea::make('code_task.starter_code')
                    ->title('Starter Code (Default)')
                    ->placeholder('// Write your solution here')
                    ->rows(10)
                    ->value($this->codeTask->starter_code),

                TextArea::make('code_task.solution_code')
                    ->title('Solution Code (Reference)')
                    ->placeholder('// Reference solution')
                    ->rows(10)
                    ->value($this->codeTask->solution_code),

                Number::make('code_task.time_limit')
                    ->title('Time Limit (seconds)')
                    ->min(1)
                    ->max(300)
                    ->value($this->codeTask->time_limit),

                Number::make('code_task.memory_limit')
                    ->title('Memory Limit (MB)')
                    ->min(16)
                    ->max(1024)
                    ->value($this->codeTask->memory_limit),

                Number::make('code_task.max_code_length')
                    ->title('Max Code Length')
                    ->min(0)
                    ->value($this->codeTask->max_code_length),

                TextArea::make('code_task.metadata')
                    ->title('Metadata (JSON)')
                    ->placeholder('{"difficulty": "medium", "tags": ["arrays", "sorting"]}')
                    ->rows(2)
                    ->value(is_array($this->codeTask->metadata) ? json_encode($this->codeTask->metadata, JSON_PRETTY_PRINT) : ($this->codeTask->metadata ?? '')),
            ]),
        ];
    }

    public function asyncUpdate(Request $request, CodeTask $codeTask)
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

        $codeTask->update($data);

        return redirect()->route('platform.code-tasks')->with('success', 'Code task updated successfully');
    }
}
