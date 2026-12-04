<?php

namespace App\Orchid\Screens\Lesson;

use App\Models\Catalog\Lesson;
use App\Orchid\Screens\BaseEditScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\Code;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Card;
use Orchid\Screen\Screen;

class LessonEditScreen extends BaseEditScreen
{
    public function name(): ?string
    {
        return 'Edit Lesson';
    }

    public function description(): ?string
    {
        return 'Edit lesson details';
    }

    protected function getResourceName(): string
    {
        return 'lesson';
    }

    protected function getResourceRoute(): string
    {
        return 'platform.lesson';
    }

    protected function getModel(): string
    {
        return Lesson::class;
    }

    protected function getTitleField(): string
    {
        return 'title';
    }

    protected function getIcon(): string
    {
        return 'fas fa-file-alt';
    }

    public function query(Lesson $lesson): iterable
    {
        return [
            'lesson' => $lesson->load(['module.track', 'codeTask', 'quizQuestions']),
        ];
    }

    protected function getFormFields(): iterable
    {
        return [
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('lesson.title')
                                ->title('Lesson Title')
                                ->placeholder('Introduction to React Components')
                                ->required()
                                ->help('The main title of the lesson'),

                            Select::make('lesson.module_id')
                                ->title('Module')
                                ->options(\App\Models\Catalog\Module::with('track')->get()->mapWithKeys(function($m) { return [$m->id => $m->title.' ('.$m->track?->title.')']; })->toArray())
                                ->empty('Select a module')
                                ->required()
                                ->help('Parent module'),

                            Select::make('lesson.type')
                                ->title('Lesson Type')
                                ->options([
                                    'video' => 'Video Lesson',
                                    'text' => 'Text/Article',
                                    'quiz' => 'Quiz',
                                    'code_task' => 'Code Task',
                                    'assignment' => 'Assignment',
                                ])
                                ->empty('Select type')
                                ->required()
                                ->help('Type determines the lesson format'),

                            Input::make('lesson.sort_order')
                                ->title('Sort Order')
                                ->type('number')
                                ->value(0)
                                ->help('Display order within module'),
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
                            TextArea::make('lesson.description')
                                ->title('Description')
                                ->rows(3)
                                ->placeholder('Brief description...')
                                ->help('Shown in lesson list'),

                            TextArea::make('lesson.content')
                                ->title('Lesson Content')
                                ->rows(15)
                                ->placeholder('Full lesson content (Markdown supported)...')
                                ->help('Main content for text/video/assignment lessons. Markdown supported.'),

                            Input::make('lesson.video_url')
                                ->title('Video URL')
                                ->type('url')
                                ->placeholder('https://youtube.com/watch?v=... or https://vimeo.com/...')
                                ->help('YouTube/Vimeo embed URL (for video lessons)'),

                            Input::make('lesson.estimated_minutes')
                                ->title('Estimated Duration (minutes)')
                                ->type('number')
                                ->min(0)
                                ->placeholder('30')
                                ->help('Approximate time to complete'),

                            CheckBox::make('lesson.is_published')
                                ->title('Published')
                                ->value(false)
                                ->sendTrueOrFalse()
                                ->help('Visible to students'),

                            CheckBox::make('lesson.is_free')
                                ->title('Free Access')
                                ->value(false)
                                ->sendTrueOrFalse()
                                ->help('Available without enrollment'),
                        ];
                    }
                },
                'Content & Settings',
                'fas fa-cog'
            ),

            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Code::make('lesson.quiz_config')
                                ->title('Quiz Configuration (JSON)')
                                ->language('json')
                                ->placeholder('{"passing_score": 70, "randomize": true, "time_limit": 30}')
                                ->help('JSON config for quiz lessons: passing_score, randomize, time_limit, show_explanation'),
                        ];
                    }
                },
                'Quiz Settings',
                'fas fa-question-circle'
            ),

            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('lesson.stats.quiz_questions_count')
                                ->title('Quiz Questions')
                                ->type('number')
                                ->readonly()
                                ->popover('Number of questions in this quiz'),

                            Input::make('lesson.stats.has_code_task')
                                ->title('Has Code Task')
                                ->type('text')
                                ->readonly()
                                ->popover('Whether this lesson has a code task'),
                        ];
                    }
                },
                'Statistics',
                'fas fa-chart-bar'
            ),
        ];
    }

    protected function validationRules(): array
    {
        return [
            'lesson.title' => 'required|string|max:255',
            'lesson.module_id' => 'required|exists:modules,id',
            'lesson.type' => 'required|in:video,text,quiz,code_task,assignment',
            'lesson.sort_order' => 'nullable|integer|min:0',
            'lesson.description' => 'nullable|string',
            'lesson.content' => 'nullable|string',
            'lesson.video_url' => 'nullable|url',
            'lesson.estimated_minutes' => 'nullable|integer|min:0',
            'lesson.is_published' => 'boolean',
            'lesson.is_free' => 'boolean',
            'lesson.quiz_config' => 'nullable|json',
        ];
    }
}
