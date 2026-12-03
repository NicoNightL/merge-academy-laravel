<?php

namespace App\Orchid\Screens;

use App\Models\Catalog\Module;
use App\Models\Catalog\Track;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;

class ModuleEditScreen extends Screen
{
    public $module;

    public function name(): ?string
    {
        return 'Edit Module: '.($this->module->title ?? '');
    }

    public function description(): ?string
    {
        return 'Update module details';
    }

    public function query(Module $module): iterable
    {
        $this->module = $module;

        return [
            'module' => $module,
            'tracks' => Track::where('status', 'published')->orderBy('title')->get(['id', 'title']),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Back to Modules')
                ->icon('arrow-left')
                ->route('platform.modules')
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
                        Select::make('module.track_id')
                            ->title('Track')
                            ->fromModel(Track::where('status', 'published')->orderBy('title')->get(), 'title')
                            ->required()
                            ->value($this->module->track_id),

                        Input::make('module.title')
                            ->title('Title')
                            ->placeholder('Enter module title')
                            ->required()
                            ->value($this->module->title),

                        TextArea::make('module.description')
                            ->title('Description')
                            ->placeholder('Module description')
                            ->rows(3)
                            ->value($this->module->description),

                        Number::make('module.sort_order')
                            ->title('Sort Order')
                            ->min(0)
                            ->value($this->module->sort_order ?? 0),

                        Select::make('module.status')
                            ->title('Status')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Published',
                                'archived' => 'Archived',
                            ])
                            ->required()
                            ->value($this->module->status),

                        TextArea::make('module.unlock_rule')
                            ->title('Unlock Rule (JSON)')
                            ->placeholder('{"type": "previous_module_completed", "module_id": 1}')
                            ->rows(2)
                            ->help('Module unlock conditions')
                            ->value($this->module->unlock_rule),

                        DateTimer::make('module.available_at')
                            ->title('Available At')
                            ->format('YYYY-MM-DD HH:mm')
                            ->allowEmpty()
                            ->value($this->module->available_at),
                    ];
                }
            },
        ];
    }

    public function asyncEdit(Request $request)
    {
        $validated = $request->validate([
            'module.track_id' => 'required|exists:tracks,id',
            'module.title' => 'required|string|max:255',
            'module.description' => 'nullable|string',
            'module.sort_order' => 'nullable|integer|min:0',
            'module.status' => 'required|in:draft,published,archived',
            'module.unlock_rule' => 'nullable|json',
            'module.available_at' => 'nullable|date',
        ]);

        $this->module->update($validated['module']);

        return redirect()->route('platform.modules')->with('success', 'Module updated successfully');
    }
}
