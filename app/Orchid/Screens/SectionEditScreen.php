<?php

namespace App\Orchid\Screens;

use App\Models\Catalog\Section;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Color;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;

class SectionEditScreen extends Screen
{
    public $section;

    public function name(): ?string
    {
        return 'Edit Section: '.($this->section->title ?? '');
    }

    public function description(): ?string
    {
        return 'Update section details';
    }

    public function query(Section $section): iterable
    {
        $this->section = $section;

        return [
            'section' => $section,
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Back to Sections')
                ->icon('arrow-left')
                ->route('platform.sections')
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
                        Input::make('section.title')
                            ->title('Title')
                            ->placeholder('Enter section title')
                            ->required()
                            ->value($this->section->title),

                        Input::make('section.slug')
                            ->title('Slug')
                            ->placeholder('Enter unique slug (e.g., web-design)')
                            ->required()
                            ->help('Unique identifier for URLs')
                            ->value($this->section->slug),

                        TextArea::make('section.description')
                            ->title('Description')
                            ->placeholder('Section description')
                            ->rows(3)
                            ->value($this->section->description),

                        Input::make('section.icon')
                            ->title('Icon')
                            ->placeholder('Icon class (e.g., bi-palette)')
                            ->help('Bootstrap Icons class name')
                            ->value($this->section->icon),

                        Color::make('section.color')
                            ->title('Color')
                            ->placeholder('#6366f1')
                            ->help('Section theme color')
                            ->value($this->section->color),

                        Number::make('section.sort_order')
                            ->title('Sort Order')
                            ->min(0)
                            ->value($this->section->sort_order ?? 0)
                            ->help('Display order (lower first)'),

                        Switcher::make('section.is_active')
                            ->title('Active')
                            ->sendTrueOrFalse()
                            ->value($this->section->is_active),
                    ];
                }
            },
        ];
    }

    public function asyncEdit(Request $request)
    {
        $validated = $request->validate([
            'section.title' => 'required|string|max:255',
            'section.slug' => 'required|string|max:64|unique:sections,slug,'.$this->section->id,
            'section.description' => 'nullable|string',
            'section.icon' => 'nullable|string|max:64',
            'section.color' => 'nullable|string|max:7|regex:/^#[0-9a-fA-F]{6}$/',
            'section.sort_order' => 'nullable|integer|min:0',
            'section.is_active' => 'nullable|boolean',
        ]);

        $this->section->update($validated['section']);

        return redirect()->route('platform.sections')->with('success', 'Section updated successfully');
    }
}
