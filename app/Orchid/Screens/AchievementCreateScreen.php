<?php

namespace App\Orchid\Screens;

use App\Models\Catalog\Section;
use App\Models\Gamification\Achievement;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;

class AchievementCreateScreen extends Screen
{
    public function name(): ?string
    {
        return 'Create Achievement';
    }

    public function description(): ?string
    {
        return 'Create a new achievement';
    }

    public function query(): iterable
    {
        return [
            'sections' => Section::where('is_active', true)->orderBy('title')->get(['id', 'title']),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Back to Achievements')
                ->icon('arrow-left')
                ->route('platform.achievements')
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
                        Input::make('achievement.title')
                            ->title('Title')
                            ->placeholder('Enter achievement title')
                            ->required(),

                        TextArea::make('achievement.description')
                            ->title('Description')
                            ->placeholder('Achievement description')
                            ->rows(3),

                        Input::make('achievement.icon')
                            ->title('Icon')
                            ->placeholder('Icon class (e.g., bi-trophy)')
                            ->help('Bootstrap Icons class name'),

                        Select::make('achievement.rarity')
                            ->title('Rarity')
                            ->options([
                                'common' => 'Common',
                                'uncommon' => 'Uncommon',
                                'rare' => 'Rare',
                                'epic' => 'Epic',
                                'legendary' => 'Legendary',
                            ])
                            ->required()
                            ->value('common'),

                        Number::make('achievement.xp_reward')
                            ->title('XP Reward')
                            ->min(0)
                            ->value(0),

                        Select::make('achievement.section_id')
                            ->title('Section')
                            ->fromModel(Section::where('is_active', true)->orderBy('title')->get(), 'title')
                            ->empty('All sections'),

                        Number::make('achievement.sort_order')
                            ->title('Sort Order')
                            ->min(0)
                            ->value(0),

                        Switcher::make('achievement.is_active')
                            ->title('Active')
                            ->sendTrueOrFalse()
                            ->value(true),
                    ];
                }
            },
        ];
    }

    public function asyncCreate(Request $request)
    {
        $validated = $request->validate([
            'achievement.title' => 'required|string|max:255',
            'achievement.description' => 'nullable|string',
            'achievement.icon' => 'nullable|string|max:64',
            'achievement.rarity' => 'required|in:common,uncommon,rare,epic,legendary',
            'achievement.xp_reward' => 'required|integer|min:0',
            'achievement.section_id' => 'nullable|exists:sections,id',
            'achievement.sort_order' => 'nullable|integer|min:0',
            'achievement.is_active' => 'nullable|boolean',
        ]);

        Achievement::create($validated['achievement']);

        return redirect()->route('platform.achievements')->with('success', 'Achievement created successfully');
    }
}
