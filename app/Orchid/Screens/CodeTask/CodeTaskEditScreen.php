<?php

namespace App\Orchid\Screens\CodeTask;

use App\Models\Learning\CodeTask;
use App\Orchid\Screens\BaseEditScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Card;

class CodeTaskEditScreen extends BaseEditScreen
{
    public function name(): ?string
    {
        return 'Edit Code Task';
    }

    public function description(): ?string
    {
        return 'Edit code task challenge details';
    }

    protected function getResourceName(): string
    {
        return 'code-tasks';
    }

    protected function getResourceRoute(): string
    {
        return 'platform.code-task';
    }

    protected function getModel(): string
    {
        return CodeTask::class;
    }

    protected function getTitleField(): string
    {
        return 'title';
    }

    protected function getIcon(): string
    {
        return 'fas fa-code';
    }

    public function query(CodeTask $codeTask): iterable
    {
        return [
            'code_task' => $codeTask->load('lesson.module.track'),
        ];
    }

    protected function getFormFields(): iterable
    {
        return [
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Select::make('code_task.lesson_id')
                                ->title('Lesson')
                                ->options(\App\Models\Learning\Lesson::with('module.track')->get()->mapWithKeys(function($l) { return [$l->id => $l->title.' ('.($l->module?->title ?? '').')']; })->toArray())
                                ->empty('Select a lesson')
                                ->required()
                                ->help('Parent lesson'),

                            Input::make('code_task.title')
                                ->title('Title')
                                ->placeholder('Two Sum')
                                ->required(),

                            Select::make('code_task.language')
                                ->title('Language')
                                ->options([
                                    'javascript' => 'JavaScript',
                                    'typescript' => 'TypeScript',
                                    'python' => 'Python',
                                    'php' => 'PHP',
                                    'go' => 'Go',
                                    'rust' => 'Rust',
                                    'java' => 'Java',
                                    'cpp' => 'C++',
                                ])
                                ->empty('Select language')
                                ->required(),

                            Select::make('code_task.difficulty')
                                ->title('Difficulty')
                                ->options([
                                    1 => '1 - Easy',
                                    2 => '2 - Easy',
                                    3 => '3 - Medium',
                                    4 => '4 - Medium',
                                    5 => '5 - Hard',
                                ])
                                ->empty('Select difficulty')
                                ->required(),

                            Input::make('code_task.time_limit')
                                ->title('Time Limit (seconds)')
                                ->type('number')
                                ->min(1)
                                ->max(300)
                                ->value(60),

                            Input::make('code_task.memory_limit')
                                ->title('Memory Limit (MB)')
                                ->type('number')
                                ->min(16)
                                ->max(1024)
                                ->value(256),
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
                            TextArea::make('code_task.description')
                                ->title('Description')
                                ->rows(6)
                                ->placeholder('Describe the problem...')
                                ->required(),

                            TextArea::make('code_task.initial_code')
                                ->title('Initial Code')
                                ->rows(10)
                                ->placeholder('function solution(input) { ... }')
                                ->help('Starter code template for the user'),

                            TextArea::make('code_task.solution_code')
                                ->title('Reference Solution')
                                ->rows(10)
                                ->placeholder('function solution(input) { ... }')
                                ->help('Complete working solution for testing'),
                        ];
                    }
                },
                'Problem & Solution',
                'fas fa-file-code'
            ),

            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('code_task.test_cases')
                                ->title('Test Cases (JSON)')
                                ->placeholder('[{"input": "2 7 11 15\n9", "output": "[0,1]"}, {"input": "3 2 4\n6", "output": "[1,2]"}]')
                                ->help('Array of objects with input and expected output'),
                        ];
                    }
                },
                'Test Cases',
                'fas fa-vial'
            ),
        ];
    }

    protected function validationRules(): array
    {
        $id = $this->getModelInstance()?->id;
        return [
            'code_task.lesson_id' => 'required|exists:lessons,id',
            'code_task.title' => 'required|string|max:255',
            'code_task.language' => 'required|in:javascript,typescript,python,php,go,rust,java,cpp',
            'code_task.difficulty' => 'required|integer|between:1,5',
            'code_task.description' => 'required|string',
            'code_task.initial_code' => 'required|string',
            'code_task.solution_code' => 'required|string',
            'code_task.test_cases' => 'required|json',
            'code_task.time_limit' => 'nullable|integer|between:1,300',
            'code_task.memory_limit' => 'nullable|integer|between:16,1024',
        ];
    }
}
