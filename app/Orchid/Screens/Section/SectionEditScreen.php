<?php

namespace App\Orchid\Screens\Section;

use App\Models\Catalog\Section;
use App\Orchid\Screens\BaseEditScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Card;
use Orchid\Screen\Screen;

class SectionEditScreen extends BaseEditScreen
{
    public function name(): ?string
    {
        return 'Edit Section';
    }

    public function description(): ?string
    {
        return 'Edit section details';
    }

    protected function getResourceName(): string
    {
        return 'section';
    }

    protected function getResourceRoute(): string
    {
        return 'platform.section';
    }

    protected function getModel(): string
    {
        return Section::class;
    }

    protected function getTitleField(): string
    {
        return 'title';
    }

    protected function getIcon(): string
    {
        return 'fas fa-folder';
    }

    public function query(Section $section): iterable
    {
        return [
            'section' => $section->load(['parent', 'children', 'tracks']),
        ];
    }

    protected function getFormFields(): iterable
    {
        return [
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('section.title')
                                ->title('Section Title')
                                ->placeholder('Web Development')
                                ->required()
                                ->help('The main title of the section'),

                            Input::make('section.slug')
                                ->title('Slug (URL)')
                                ->placeholder('web-development')
                                ->required()
                                ->help('Unique URL identifier'),

                            Select::make('section.parent_id')
                                ->title('Parent Section')
                                ->options([0 => 'Top Level'] + Section::whereNull('parent_id')->where('id', '!=', $this->getModelInstance()?->id)->pluck('title', 'id')->toArray())
                                ->empty('No Parent (Top Level)')
                                ->help('Create sub-sections by selecting a parent'),

                            Input::make('section.sort_order')
                                ->title('Sort Order')
                                ->type('number')
                                ->value(0)
                                ->help('Display order'),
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
                            TextArea::make('section.description')
                                ->title('Description')
                                ->rows(4)
                                ->placeholder('Section description...')
                                ->help('Shown on section page'),

                            Input::make('section.icon')
                                ->title('Font Awesome Icon')
                                ->placeholder('fas fa-code')
                                ->help('Font Awesome 5 class (e.g., fas fa-code, fas fa-laptop-code)'),

                            Input::make('section.color')
                                ->title('Theme Color')
                                ->type('color')
                                ->value('#6366f1')
                                ->help('Accent color for this section'),

                            CheckBox::make('section.is_active')
                                ->title('Active')
                                ->value(true)
                                ->sendTrueOrFalse()
                                ->help('Visible to users'),
                        ];
                    }
                },
                'Appearance & Settings',
                'fas fa-palette'
            ),

            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('section.cover_image')
                                ->title('Cover Image')
                                ->type('file')
                                ->accept('image/*')
                                ->help('Section cover image (recommended 1200x400px)'),

                            Input::make('section.meta_title')
                                ->title('Meta Title')
                                ->placeholder('Auto-generated from title')
                                ->help('SEO title (max 60 chars)'),

                            TextArea::make('section.meta_description')
                                ->title('Meta Description')
                                ->rows(3)
                                ->placeholder('Auto-generated from description')
                                ->help('SEO description (max 160 chars)'),
                        ];
                    }
                },
                'Media & SEO',
                'fas fa-image'
            ),

            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('section.stats.tracks_count')
                                ->title('Total Tracks')
                                ->type('number')
                                ->readonly()
                                ->popover('All tracks in this section'),

                            Input::make('section.stats.published_tracks')
                                ->title('Published Tracks')
                                ->type('number')
                                ->readonly()
                                ->popover('Published tracks'),

                            Input::make('section.stats.total_enrollments')
                                ->title('Total Enrollments')
                                ->type('number')
                                ->readonly()
                                ->popover('All enrollments in section tracks'),

                            Input::make('section.stats.active_enrollments')
                                ->title('Active Enrollments')
                                ->type('number')
                                ->readonly()
                                ->popover('Currently active'),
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
        $sectionId = $this->getModelInstance()?->id;
        return [
            'section.title' => 'required|string|max:255',
            'section.slug' => 'required|string|max:255|unique:sections,slug,'.$sectionId,
            'section.parent_id' => 'nullable|exists:sections,id',
            'section.sort_order' => 'nullable|integer|min:0',
            'section.description' => 'nullable|string',
            'section.icon' => 'nullable|string|max:100',
            'section.color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'section.is_active' => 'boolean',
            'section.cover_image' => 'nullable|file|image|max:5120',
            'section.meta_title' => 'nullable|string|max:60',
            'section.meta_description' => 'nullable|string|max:160',
        ];
    }

    protected function beforeSave(array $data): array
    {
        $slug = $data['section']['slug'];
        $counter = 1;
        $sectionId = $this->getModelInstance()?->id;
        while (Section::where('slug', $slug)->where('id', '!=', $sectionId)->exists()) {
            $slug = $data['section']['slug'].'-'.$counter++;
        }
        $data['section']['slug'] = $slug;

        return $data;
    }
}
