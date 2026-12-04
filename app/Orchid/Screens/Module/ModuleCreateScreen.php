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

class ModuleCreateScreen extends BaseEditScreen
{
    public function name(): ?string
    {
        return 'Create Module';
    }

    public function description(): ?string
    {
        return 'Create a new course module';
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
