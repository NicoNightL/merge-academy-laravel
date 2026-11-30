<?php

namespace App\Orchid\Screens;

use App\Models\Learning\Lesson;
use App\Models\Catalog\Module;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Fields\Color;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Illuminate\Http\Request;

class LessonCreateScreen extends Screen
{
    public function name(): ?string
    {
        return 'Create Lesson';
    }

    public function description(): ?string
    {
        return 'Create a new course lesson';
    }

    public function query(): iterable
    {
        return [
            'modules' => Module::where('status', 'published')->with('track')->get()->mapWithKeys(function ($module) {
                return [$module->id => $module->track->title . ' / ' . $module->title];
            }),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Back to Lessons')
                ->icon('arrow-left')
                ->route('platform.lessons')
                ->method('redirect'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Rows::make([
                Select::make('lesson.module_id')
                    ->title('Module')
                    ->fromModel(Module::where('status', 'published')->with('track')->get()->mapWithKeys(function ($module) {
                        return [$module->id => $module->track->title . ' / ' . $module->title];
                    }))
                    ->required(),

                Input::make('lesson.title')
                    ->title('Title')
                    ->placeholder('Enter lesson title')
                    ->required(),

                Input::make('lesson.slug')
                    ->title('Slug')
                    ->placeholder('Enter unique slug')
                    ->required()
                    ->help('Unique identifier for URLs'),

                Select::make('lesson.type')
                    ->title('Lesson Type')
                    ->options([
                        'theory' => 'Theory/Reading',
                        'video' => 'Video Lesson',
                        'quiz' => 'Quiz',
                        'code_task' => 'Code Task',
                        'field_task' => 'Field Task',
                        'assignment' => 'Assignment',
                    ])
                    ->required()
                    ->value('theory'),

                TextArea::make('lesson.content')
                    ->title('Content (JSON)')
                    ->placeholder('{"blocks": [...]}')
                    ->rows(3),

                Input::make('lesson.video_url')
                    ->title('Video URL')
                    ->placeholder('https://youtube.com/...')
                    ->help('Required for video lessons'),

                Number::make('lesson.video_duration')
                    ->title('Video Duration (seconds)')
                    ->min(0)
                    ->value(0),

                Number::make('lesson.sort_order')
                    ->title('Sort Order')
                    ->min(0)
                    ->value(0),

                Select::make('lesson.status')
                    ->title('Status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->required()
                    ->value('draft'),

                Switcher::make('lesson.is_free_preview')
                    ->title('Free Preview')
                    ->sendTrueOrFalse()
                    ->value(false),

                TextArea::make('lesson.settings')
                    ->title('Settings (JSON)')
                    ->placeholder('{"passing_score": 70, "shuffle_options": true}')
                    ->rows(2),
            ]),
        ];
    }

    public function asyncCreate(Request $request)
    {
        $validated = $request->validate([
            'lesson.module_id' => 'required|exists:modules,id',
            'lesson.title' => 'required|string|max:255',
            'lesson.slug' => 'required|string|max:100|unique:lessons,slug',
            'lesson.type' => 'required|in:theory,video,quiz,code_task,field_task,assignment',
            'lesson.content' => 'nullable|string',
            'lesson.video_url' => 'nullable|url|max:500',
            'lesson.video_duration' => 'nullable|integer|min:0',
            'lesson.sort_order' => 'nullable|integer|min:0',
            'lesson.status' => 'required|in:draft,published,archived',
            'lesson.is_free_preview' => 'boolean',
            'lesson.settings' => 'nullable|string',
        ]);

        $data = $validated['lesson'];
        foreach (['content', 'settings'] as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = json_decode($data[$field], true) ?? [];
            }
        }

        Lesson::create($data);

        return redirect()->route('platform.lessons')->with('success', 'Lesson created successfully');
    }
}
