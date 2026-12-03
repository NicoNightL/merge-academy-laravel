<?php

namespace App\Orchid\Screens;

use App\Models\Learning\Lesson;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class LessonScreen extends Screen
{
    public function name(): ?string
    {
        return 'Lessons';
    }

    public function description(): ?string
    {
        return 'Manage course lessons';
    }

    public function query(): iterable
    {
        return [
            'lessons' => Lesson::query()
                ->with(['module.track'])
                ->orderBy('sort_order')
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Create Lesson')
                ->icon('plus')
                ->route('platform.lesson.create'),
        ];
    }

    public function layout(): iterable
    {
        $table = new class('lessons') extends Table
        {
            protected $target = 'lessons';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('title', 'Title')->sort(),
                    TD::make('module.title', 'Module')->sort(),
                    TD::make('type', 'Type')->width('120px')->render(function (Lesson $lesson) {
                        $icons = [
                            'theory' => 'bi-book',
                            'video' => 'bi-play-circle',
                            'quiz' => 'bi-question-circle',
                            'code_task' => 'bi-code-square',
                            'field_task' => 'bi-geo-alt',
                            'assignment' => 'bi-file-earmark-text',
                        ];
                        $icon = $icons[$lesson->type] ?? 'bi-file';

                        return '<i class="'.$icon.' me-1"></i>'.ucfirst(str_replace('_', ' ', $lesson->type));
                    }),
                    TD::make('sort_order', 'Order')->sort()->width('80px'),
                    TD::make('status', 'Status')->width('120px')->render(function (Lesson $lesson) {
                        $colors = [
                            'draft' => 'secondary',
                            'published' => 'success',
                            'archived' => 'warning',
                        ];
                        $color = $colors[$lesson->status] ?? 'secondary';

                        return '<span class="badge badge-'.$color.'">'.ucfirst($lesson->status).'</span>';
                    }),
                    TD::make('is_free_preview', 'Free')->width('60px')->render(function (Lesson $lesson) {
                        return $lesson->is_free_preview
                        ? '<span class="badge badge-success">Yes</span>'
                        : '<span class="badge badge-secondary">No</span>';
                    }),
                    TD::make('created_at', 'Created')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (Lesson $lesson) {
                        return Link::make('Edit')
                            ->route('platform.lesson.edit', $lesson->id)
                            ->icon('pencil')
                            ->class('btn btn-sm btn-outline-primary me-1')
                            ->toHtml().
                        Link::make('Delete')
                            ->route('platform.lesson.destroy', $lesson->id)
                            ->icon('trash')
                            ->class('btn btn-sm btn-outline-danger')
                            ->confirm('Are you sure you want to delete this lesson?')
                            ->toHtml();
                    }),
                ];
            }
        };
        $table->title('Lessons');

        return [$table];
    }
}
