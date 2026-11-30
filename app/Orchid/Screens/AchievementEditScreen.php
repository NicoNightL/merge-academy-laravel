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

class AchievementEditScreen extends Screen
{
    public $achievement;

    public function name(): ?string
    {
        return 'Edit Achievement: ' . ($this->achievement->name ?? '');
    }

    public function description(): ?string
    {
        return 'Update achievement';
    }

    public function query(Achievement $achievement): iterable
    {
        $this->achievement = $achievement;
        return [
            'achievement' => $achievement,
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
                    ->placeholder('Unique code')
                    ->required()
                    ->maxlength(64)
                    ->value($this->achievement->code),

                Input::make('achievement.name')
                    ->title('Name')
                    ->placeholder('Achievement name')
                    ->required()
                    ->value($this->achievement->name),

                TextArea::make('achievement.description')
                    ->title('Description')
                    ->placeholder('What this achievement is for')
                    ->rows(3)
                    ->value($this->achievement->description),

                Input::make('achievement.icon')
                    ->title('Icon')
                    ->placeholder('bi-trophy')
                    ->value($this->achievement->icon),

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
                    ->value($this->achievement->rarity),

                Select::make('achievement.section_id')
                    ->title('Section')
                    ->fromModel(Section::orderBy('sort_order')->get(), 'title')
                    ->empty('Global (no section)')
                    ->value($this->achievement->section_id),

                TextArea::make('achievement.criteria')
                    ->title('Criteria (JSON)')
                    ->placeholder('{"type": "lessons_completed", "threshold": 10}')
                    ->rows(3)
                    ->required()
                    ->value(is_array($this->achievement->criteria) ? json_encode($this->achievement->criteria, JSON_PRETTY_PRINT) : ($this->achievement->criteria ?? '')),

                Number::make('achievement.xp_reward')
                    ->title('XP Reward')
                    ->min(0)
                    ->value($this->achievement->xp_reward),

                Switcher::make('achievement.is_active')
                    ->title('Active')
                    ->sendTrueOrFalse()
                    ->value($this->achievement->is_active),
            ]),
        ];
    }

    public function asyncUpdate(Request $request, Achievement $achievement)
    {
        $validated = $request->validate([
            'achievement.code' => 'required|string|max:64|unique:achievements,code,' . $achievement->id,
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

        $achievement->update($data);

        return redirect()->route('platform.achievements')->with('success', 'Achievement updated successfully');
    }
}
