<?php

namespace App\Orchid\Screens;

use App\Models\Gamification\Achievement;
use App\Models\Catalog\Section;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Illuminate\Http\Request;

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
            'sections' => Section::orderBy('sort_order')->get(['id', 'title']),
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
            Rows::make([
                Input::make('achievement.code')
                    ->title('Code')
                    ->placeholder('Unique code (e.g., FIRST_LESSON)')
                    ->required()
                    ->maxlength(64),

                Input::make('achievement.name')
                    ->title('Name')
                    ->placeholder('Achievement name')
                    ->required(),

                TextArea::make('achievement.description')
                    ->title('Description')
                    ->placeholder('What this achievement is for')
                    ->rows(3),

                Input::make('achievement.icon')
                    ->title('Icon')
                    ->placeholder('bi-trophy')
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

                Select::make('achievement.section_id')
                    ->title('Section')
                    ->fromModel(Section::orderBy('sort_order')->get(), 'title')
                    ->empty('Global (no section)'),

                TextArea::make('achievement.criteria')
                    ->title('Criteria (JSON)')
                    ->placeholder('{"type": "lessons_completed", "threshold": 10}')
                    ->rows(3)
                    ->required()
                    ->help('Achievement unlock criteria'),

                Number::make('achievement.xp_reward')
                    ->title('XP Reward')
                    ->min(0)
                    ->value(0),

                Switcher::make('achievement.is_active')
                    ->title('Active')
                    ->sendTrueOrFalse()
                    ->value(true),
            ]),
        ];
    }

    public function asyncCreate(Request $request)
    {
        $validated = $request->validate([
            'achievement.code' => 'required|string|max:64|unique:achievements,code',
            'achievement.name' => 'required|string|max:255',
            'achievement.description' => 'nullable|string',
            'achievement.icon' => 'nullable|string|max:64',
            'achievement.rarity' => 'required|in:common,uncommon,rare,epic,legendary',
            'achievement.section_id' => 'nullable|exists:sections,id',
            'achievement.criteria' => 'required|string',
            'achievement.xp_reward' => 'nullable|integer|min:0',
            'achievement.is_active' => 'boolean',
        ]);

        $data = $validated['achievement'];
        if (isset($data['criteria']) && is_string($data['criteria'])) {
            $data['criteria'] = json_decode($data['criteria'], true) ?? [];
        }

        Achievement::create($data);

        return redirect()->route('platform.achievements')->with('success', 'Achievement created successfully');
    }
}
