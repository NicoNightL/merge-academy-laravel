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
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Illuminate\Http\Request;

class LessonEditScreen extends Screen
{
    public $lesson;

    public function name(): ?string
    {
        return 'Edit Lesson: ' . ($this->lesson->title ?? '');
    }

    public function description(): ?string
    {
        return 'Update lesson details';
    }

    public function query(Lesson $lesson): iterable
    {
        $this->lesson = $lesson;
        return [
            'lesson' => $lesson,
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
                    ->required()
                    ->value($this->lesson->module_id),

                Input::make('lesson.title')
                    ->title('Title')
                    ->placeholder('Enter lesson title')
                    ->required()
                    ->value($this->lesson->title),

                Input::make('lesson.slug')
                    ->title('Slug')
                    ->placeholder('Enter unique slug')
                    ->required()
                    ->help('Unique identifier for URLs')
                    ->value($this->lesson->slug),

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
                    ->value($this->lesson->type),

                TextArea::make('lesson.content')
                    ->title('Content (JSON)')
                    ->placeholder('{"blocks": [...]}')
                    ->rows(3)
                    ->value(is_array($this->lesson->content) ? json_encode($this->lesson->content, JSON_PRETTY_PRINT) : ($this->lesson->content ?? '')),

                Input::make('lesson.video_url')
                    ->title('Video URL')
                    ->placeholder('https://youtube.com/...')
                    ->value($this->lesson->video_url),

                Number::make('lesson.video_duration')
                    ->title('Video Duration (seconds)')
                    ->min(0)
                    ->value($this->lesson->video_duration),

                Number::make('lesson.sort_order')
                    ->title('Sort Order')
                    ->min(0)
                    ->value($this->lesson->sort_order),

                Select::make('lesson.status')
                    ->title('Status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->required()
                    ->value($this->lesson->status),

                Switcher::make('lesson.is_free_preview')
                    ->title('Free Preview')
                    ->sendTrueOrFalse()
                    ->value($this->lesson->is_free_preview),

                TextArea::make('lesson.settings')
                    ->title('Settings (JSON)')
                    ->placeholder('{"passing_score": 70, "shuffle_options": true}')
                    ->rows(2)
                    ->value(is_array($this->lesson->settings) ? json_encode($this->lesson->settings, JSON_PRETTY_PRINT) : ($this->lesson->settings ?? '')),
            ]),
        ];
    }

    public function asyncUpdate(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'lesson.module_id' => 'required|exists:modules,id',
            'lesson.title' => 'required|string|max:255',
            'lesson.slug' => 'required|string|max:100|unique:lessons,slug,' . $lesson->id,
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

        $lesson->update($data);

        return redirect()->route('platform.lessons')->with('success', 'Lesson updated successfully');
    }
}
