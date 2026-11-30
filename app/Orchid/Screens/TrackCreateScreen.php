<?php

namespace App\Orchid\Screens;

use App\Models\Catalog\Track;
use App\Models\Catalog\Section;
use App\Models\Auth\User;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Fields\Color;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Illuminate\Http\Request;

class TrackCreateScreen extends Screen
{
    public function name(): ?string
    {
        return 'Create Track';
    }

    public function description(): ?string
    {
        return 'Create a new learning track';
    }

    public function query(): iterable
    {
        return [
            'sections' => Section::where('is_active', true)->orderBy('sort_order')->get(['id', 'title']),
            'instructors' => User::whereHas('roles', fn($q) => $q->where('name', 'instructor'))->get(['id', 'name', 'email']),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Back to Tracks')
                ->icon('arrow-left')
                ->route('platform.tracks')
                ->method('redirect'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Rows::make([
                Select::make('track.section_id')
                    ->title('Section')
                    ->fromModel(Section::where('is_active', true)->orderBy('sort_order')->get(), 'title')
                    ->required(),

                Input::make('track.title')
                    ->title('Title')
                    ->placeholder('Enter track title')
                    ->required(),

                Input::make('track.slug')
                    ->title('Slug')
                    ->placeholder('Enter unique slug')
                    ->required()
                    ->help('Unique identifier for URLs'),

                TextArea::make('track.description')
                    ->title('Description')
                    ->placeholder('Full track description')
                    ->rows(4),

                TextArea::make('track.short_description')
                    ->title('Short Description')
                    ->placeholder('Brief summary for cards')
                    ->rows(2)
                    ->help('Max 500 characters'),

                Select::make('track.kind')
                    ->title('Track Kind')
                    ->options([
                        'standard' => 'Standard Course',
                        'quest' => 'Quest/Adventure',
                        'seasonal' => 'Seasonal Event',
                        'marathon' => 'Marathon',
                        'sandbox' => 'Sandbox/Practice',
                    ])
                    ->required()
                    ->value('standard'),

                Select::make('track.level')
                    ->title('Difficulty Level')
                    ->options([
                        'beginner' => 'Beginner',
                        'intermediate' => 'Intermediate',
                        'advanced' => 'Advanced',
                    ])
                    ->required()
                    ->value('beginner'),

                Select::make('track.status')
                    ->title('Status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->required()
                    ->value('draft'),

                Switcher::make('track.is_free')
                    ->title('Free Track')
                    ->sendTrueOrFalse()
                    ->value(true),

                Input::make('track.price')
                    ->title('Price (in minor units)')
                    ->type('number')
                    ->min(0)
                    ->value(0)
                    ->help('Price in cents/kopecks'),

                Input::make('track.currency')
                    ->title('Currency')
                    ->value('RUB')
                    ->maxlength(3),

                Select::make('track.instructor_id')
                    ->title('Instructor')
                    ->fromModel(User::whereHas('roles', fn($q) => $q->where('name', 'instructor'))->get(), 'name')
                    ->empty('Select instructor...'),

                Number::make('track.estimated_hours')
                    ->title('Estimated Hours')
                    ->min(0)
                    ->value(0),

                Color::make('track.color')
                    ->title('Theme Color')
                    ->placeholder('#6366f1'),

                TextArea::make('track.mechanics')
                    ->title('Mechanics (JSON)')
                    ->placeholder('{"prerequisites": [], "gamification": {...}}')
                    ->rows(3)
                    ->help('Track mechanics configuration'),

                DateTimer::make('track.published_at')
                    ->title('Published At')
                    ->format('YYYY-MM-DD HH:mm')
                    ->allowEmpty(),
            ]),
        ];
    }

    public function asyncCreate(Request $request)
    {
        $validated = $request->validate([
            'track.section_id' => 'required|exists:sections,id',
            'track.title' => 'required|string|max:255',
            'track.slug' => 'required|string|max:100|unique:tracks,slug',
            'track.description' => 'nullable|string',
            'track.short_description' => 'nullable|string|max:500',
            'track.kind' => 'required|in:standard,quest,seasonal,marathon,sandbox',
            'track.level' => 'required|in:beginner,intermediate,advanced',
            'track.status' => 'required|in:draft,published,archived',
            'track.is_free' => 'boolean',
            'track.price' => 'nullable|integer|min:0',
            'track.currency' => 'nullable|string|size:3',
            'track.instructor_id' => 'nullable|exists:users,id',
            'track.estimated_hours' => 'nullable|integer|min:0',
            'track.color' => 'nullable|string|max:7|regex:/^#[0-9a-fA-F]{6}$/',
            'track.mechanics' => 'nullable|string',
            'track.published_at' => 'nullable|date',
        ]);

        $data = $validated['track'];
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        if (isset($data['mechanics']) && is_string($data['mechanics'])) {
            $data['mechanics'] = json_decode($data['mechanics'], true) ?? [];
        }

        Track::create($data);

        return redirect()->route('platform.tracks')->with('success', 'Track created successfully');
    }
}
