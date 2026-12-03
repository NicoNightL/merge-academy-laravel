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

class AchievementEditScreen extends Screen
{
    public $achievement;

    public function name(): ?string
    {
        return 'Edit Achievement: '.($this->achievement->title ?? '');
    }

    public function description(): ?string
    {
        return 'Update achievement details';
    }

    public function query(Achievement $achievement): iterable
    {
        $this->achievement = $achievement;

        return [
            'achievement' => $achievement,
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
                            ->required()
                            ->value($this->achievement->title),

                        TextArea::make('achievement.description')
                            ->title('Description')
                            ->placeholder('Achievement description')
                            ->rows(3)
                            ->value($this->achievement->description),

                        Input::make('achievement.icon')
                            ->title('Icon')
                            ->placeholder('Icon class (e.g., bi-trophy)')
                            ->help('Bootstrap Icons class name')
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

                        Number::make('achievement.xp_reward')
                            ->title('XP Reward')
                            ->min(0)
                            ->value($this->achievement->xp_reward ?? 0),

                        Select::make('achievement.section_id')
                            ->title('Section')
                            ->fromModel(Section::where('is_active', true)->orderBy('title')->get(), 'title')
                            ->empty('All sections')
                            ->value($this->achievement->section_id),

                        Number::make('achievement.sort_order')
                            ->title('Sort Order')
                            ->min(0)
                            ->value($this->achievement->sort_order ?? 0),

                        Switcher::make('achievement.is_active')
                            ->title('Active')
                            ->sendTrueOrFalse()
                            ->value($this->achievement->is_active),
                    ];
                }
            },
        ];
    }

    public function asyncEdit(Request $request)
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

        $this->achievement->update($validated['achievement']);

        return redirect()->route('platform.achievements')->with('success', 'Achievement updated successfully');
    }
}
