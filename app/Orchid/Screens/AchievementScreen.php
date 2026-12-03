<?php

namespace App\Orchid\Screens;

use App\Models\Gamification\Achievement;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class AchievementScreen extends Screen
{
    public function name(): ?string
    {
        return 'Achievements';
    }

    public function description(): ?string
    {
        return 'Manage achievements and badges';
    }

    public function query(): iterable
    {
        return [
            'achievements' => Achievement::query()
                ->with('section')
                ->orderBy('rarity')
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Create Achievement')
                ->icon('plus')
                ->route('platform.achievement.create'),
        ];
    }

    public function layout(): iterable
    {
        $table = new class('achievements') extends Table
        {
            protected $target = 'achievements';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('code', 'Code')->sort()->width('120px'),
                    TD::make('name', 'Name')->sort(),
                    TD::make('section.title', 'Section')->sort(),
                    TD::make('rarity', 'Rarity')->width('120px')->render(function (Achievement $a) {
                        $colors = [
                            'common' => 'secondary',
                            'uncommon' => 'info',
                            'rare' => 'primary',
                            'epic' => 'warning',
                            'legendary' => 'danger',
                        ];
                        $color = $colors[$a->rarity] ?? 'secondary';

                        return '<span class="badge badge-'.$color.'">'.ucfirst($a->rarity).'</span>';
                    }),
                    TD::make('xp_reward', 'XP Reward')->width('100px'),
                    TD::make('is_active', 'Active')->width('80px')->render(function (Achievement $a) {
                        return $a->is_active
                        ? '<span class="badge badge-success">Yes</span>'
                        : '<span class="badge badge-secondary">No</span>';
                    }),
                    TD::make('created_at', 'Created')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (Achievement $a) {
                        return Link::make('Edit')
                            ->route('platform.achievement.edit', $a->id)
                            ->icon('pencil')
                            ->class('btn btn-sm btn-outline-primary me-1')
                            ->toHtml().
                        Link::make('Delete')
                            ->route('platform.achievement.destroy', $a->id)
                            ->icon('trash')
                            ->class('btn btn-sm btn-outline-danger')
                            ->confirm('Are you sure you want to delete this achievement?')
                            ->toHtml();
                    }),
                ];
            }
        };
        $table->title('Achievements');

        return [$table];
    }
}
