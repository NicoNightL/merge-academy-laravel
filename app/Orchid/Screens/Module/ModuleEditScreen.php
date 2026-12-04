<?php

namespace App\Orchid\Screens\Module;

use App\Models\Catalog\Module;
use App\Orchid\Screens\BaseEditScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Card;
use Orchid\Screen\Screen;

class ModuleEditScreen extends BaseEditScreen
{
    public function name(): ?string
    {
        return 'Edit Module';
    }

    public function description(): ?string
    {
        return 'Edit module details';
    }

    protected function getResourceName(): string
    {
        return 'module';
    }

    protected function getResourceRoute(): string
    {
        return 'platform.module';
    }

    protected function getModel(): string
    {
        return Module::class;
    }

    protected function getTitleField(): string
    {
        return 'title';
    }

    protected function getIcon(): string
    {
        return 'fas fa-book';
    }

    public function query(Module $module): iterable
    {
        return [
            'module' => $module->load(['track', 'lessons']),
        ];
    }

    protected function getFormFields(): iterable
    {
        return [
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('module.title')
                                ->title('Module Title')
                                ->placeholder('Introduction to React')
                                ->required()
                                ->help('The main title of the module'),

                            Select::make('module.track_id')
                                ->title('Track')
                                ->options(\App\Models\Catalog\Track::pluck('title', 'id')->toArray())
                                ->empty('Select a track')
                                ->required()
                                ->help('Parent track'),

                            Input::make('module.sort_order')
                                ->title('Sort Order')
                                ->type('number')
                                ->value(0)
                                ->help('Display order within track'),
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
                            TextArea::make('module.description')
                                ->title('Description')
                                ->rows(4)
                                ->placeholder('Module description...')
                                ->help('Shown on module page'),

                            TextArea::make('module.learning_objectives')
                                ->title('Learning Objectives')
                                ->rows(5)
                                ->placeholder('- Understand React components
- Learn JSX syntax
- Build first component')
                                ->help('What students will learn in this module'),

                            CheckBox::make('module.is_published')
                                ->title('Published')
                                ->value(false)
                                ->sendTrueOrFalse()
                                ->help('Visible to students'),

                            CheckBox::make('module.is_free')
                                ->title('Free Access')
                                ->value(false)
                                ->sendTrueOrFalse()
                                ->help('Available without enrollment'),

                            Input::make('module.estimated_minutes')
                                ->title('Estimated Duration (minutes)')
                                ->type('number')
                                ->min(0)
                                ->placeholder('60')
                                ->help('Approximate time to complete'),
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
                            Input::make('module.stats.lessons_count')
                                ->title('Total Lessons')
                                ->type('number')
                                ->readonly()
                                ->popover('All lessons in this module'),

                            Input::make('module.stats.published_lessons')
                                ->title('Published Lessons')
                                ->type('number')
                                ->readonly()
                                ->popover('Published lessons'),

                            Input::make('module.stats.total_duration')
                                ->title('Total Duration')
                                ->type('number')
                                ->readonly()
                                ->popover('Sum of lesson durations')
                                ->suffix(' min'),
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
            'module.title' => 'required|string|max:255',
            'module.track_id' => 'required|exists:tracks,id',
            'module.sort_order' => 'nullable|integer|min:0',
            'module.description' => 'nullable|string',
            'module.learning_objectives' => 'nullable|string',
            'module.is_published' => 'boolean',
            'module.is_free' => 'boolean',
            'module.estimated_minutes' => 'nullable|integer|min:0',
        ];
    }
}
