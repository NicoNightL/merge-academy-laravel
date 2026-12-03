<?php

namespace App\Orchid\Screens;

use App\Models\Catalog\Module;
use App\Models\Learning\Lesson;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Color;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;

class LessonEditScreen extends Screen
{
    public $lesson;

    public function name(): ?string
    {
        return 'Edit Lesson: '.($this->lesson->title ?? '');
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
            'modules' => Module::where('status', 'published')->orderBy('title')->get(['id', 'title']),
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
            new class extends Rows
            {
                public function fields(): iterable
                {
                    return [
                        Select::make('lesson.module_id')
                            ->title('Module')
                            ->fromModel(Module::where('status', 'published')->orderBy('title')->get(), 'title')
                            ->required()
                            ->value($this->lesson->module_id),

                        Input::make('lesson.title')
                            ->title('Title')
                            ->placeholder('Enter lesson title')
                            ->required()
                            ->value($this->lesson->title),

                        TextArea::make('lesson.description')
                            ->title('Description')
                            ->placeholder('Lesson description')
                            ->rows(3)
                            ->value($this->lesson->description),

                        Select::make('lesson.type')
                            ->title('Lesson Type')
                            ->options([
                                'theory' => 'Theory',
                                'video' => 'Video',
                                'practice' => 'Practice',
                                'quiz' => 'Quiz',
                                'code_task' => 'Code Task',
                                'field_task' => 'Field Task',
                                'assignment' => 'Assignment',
                            ])
                            ->required()
                            ->value($this->lesson->type),

                        Number::make('lesson.sort_order')
                            ->title('Sort Order')
                            ->min(0)
                            ->value($this->lesson->sort_order ?? 0),

                        Switcher::make('lesson.is_free')
                            ->title('Free Lesson')
                            ->sendTrueOrFalse()
                            ->value($this->lesson->is_free),

                        Input::make('lesson.price')
                            ->title('Price (minor units)')
                            ->type('number')
                            ->min(0)
                            ->value($this->lesson->price ?? 0),

                        Color::make('lesson.color')
                            ->title('Theme Color')
                            ->placeholder('#6366f1')
                            ->value($this->lesson->color),

                        TextArea::make('lesson.content')
                            ->title('Content (Markdown)')
                            ->placeholder('# Lesson Content\n\nYour lesson content here...')
                            ->rows(10)
                            ->value($this->lesson->content),

                        TextArea::make('lesson.video_url')
                            ->title('Video URL')
                            ->placeholder('https://youtube.com/watch?v=...')
                            ->value($this->lesson->video_url),

                        Switcher::make('lesson.is_published')
                            ->title('Published')
                            ->sendTrueOrFalse()
                            ->value($this->lesson->is_published),
                    ];
                }
            },
        ];
    }

    public function asyncEdit(Request $request)
    {
        $validated = $request->validate([
            'lesson.module_id' => 'required|exists:modules,id',
            'lesson.title' => 'required|string|max:255',
            'lesson.description' => 'nullable|string',
            'lesson.type' => 'required|in:theory,video,practice,quiz,code_task,field_task,assignment',
            'lesson.sort_order' => 'nullable|integer|min:0',
            'lesson.is_free' => 'nullable|boolean',
            'lesson.price' => 'nullable|integer|min:0',
            'lesson.color' => 'nullable|string|max:7|regex:/^#[0-9a-fA-F]{6}$/',
            'lesson.content' => 'nullable|string',
            'lesson.video_url' => 'nullable|string|max:500',
            'lesson.is_published' => 'nullable|boolean',
        ]);

        $this->lesson->update($validated['lesson']);

        return redirect()->route('platform.lessons')->with('success', 'Lesson updated successfully');
    }
}
