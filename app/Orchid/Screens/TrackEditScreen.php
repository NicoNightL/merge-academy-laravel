<?php

namespace App\Orchid\Screens;

use App\Models\Auth\User;
use App\Models\Catalog\Section;
use App\Models\Catalog\Track;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Color;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;

class TrackEditScreen extends Screen
{
    public $track;

    public function name(): ?string
    {
        return 'Edit Track: '.($this->track->title ?? '');
    }

    public function description(): ?string
    {
        return 'Update track details';
    }

    public function query(Track $track): iterable
    {
        $this->track = $track;

        return [
            'track' => $track,
            'sections' => Section::where('is_active', true)->orderBy('sort_order')->get(['id', 'title']),
            'instructors' => User::whereHas('roles', fn ($q) => $q->where('name', 'instructor'))->get(['id', 'name', 'email']),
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
            new class extends Rows
            {
                public function fields(): iterable
                {
                    return [
                        Select::make('track.section_id')
                            ->title('Section')
                            ->fromModel(Section::where('is_active', true)->orderBy('sort_order')->get(), 'title')
                            ->required()
                            ->value($this->track->section_id),

                        Input::make('track.title')
                            ->title('Title')
                            ->placeholder('Enter track title')
                            ->required()
                            ->value($this->track->title),

                        Input::make('track.slug')
                            ->title('Slug')
                            ->placeholder('Enter unique slug')
                            ->required()
                            ->help('Unique identifier for URLs')
                            ->value($this->track->slug),

                        TextArea::make('track.description')
                            ->title('Description')
                            ->placeholder('Full track description')
                            ->rows(4)
                            ->value($this->track->description),

                        TextArea::make('track.short_description')
                            ->title('Short Description')
                            ->placeholder('Brief summary for cards')
                            ->rows(2)
                            ->value($this->track->short_description),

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
                            ->value($this->track->kind),

                        Select::make('track.level')
                            ->title('Difficulty Level')
                            ->options([
                                'beginner' => 'Beginner',
                                'intermediate' => 'Intermediate',
                                'advanced' => 'Advanced',
                            ])
                            ->required()
                            ->value($this->track->level),

                        Select::make('track.status')
                            ->title('Status')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Published',
                                'archived' => 'Archived',
                            ])
                            ->required()
                            ->value($this->track->status),

                        Switcher::make('track.is_free')
                            ->title('Free Track')
                            ->sendTrueOrFalse()
                            ->value($this->track->is_free),

                        Input::make('track.price')
                            ->title('Price (in minor units)')
                            ->type('number')
                            ->min(0)
                            ->value($this->track->price ?? 0)
                            ->help('Price in cents/kopecks'),

                        Input::make('track.currency')
                            ->title('Currency')
                            ->value($this->track->currency ?? 'RUB')
                            ->maxlength(3),

                        Select::make('track.instructor_id')
                            ->title('Instructor')
                            ->fromModel(User::whereHas('roles', fn ($q) => $q->where('name', 'instructor'))->get(), 'name')
                            ->empty('Select instructor...')
                            ->value($this->track->instructor_id),

                        Number::make('track.estimated_hours')
                            ->title('Estimated Hours')
                            ->min(0)
                            ->value($this->track->estimated_hours ?? 0),

                        Color::make('track.color')
                            ->title('Theme Color')
                            ->placeholder('#6366f1')
                            ->value($this->track->color),

                        TextArea::make('track.mechanics')
                            ->title('Mechanics')
                            ->placeholder('Game mechanics description')
                            ->rows(3)
                            ->value($this->track->mechanics),

                        DateTimer::make('track.published_at')
                            ->title('Published At')
                            ->enableTime()
                            ->value($this->track->published_at),

                        DateTimer::make('track.starts_at')
                            ->title('Starts At')
                            ->enableTime()
                            ->value($this->track->starts_at),

                        DateTimer::make('track.ends_at')
                            ->title('Ends At')
                            ->enableTime()
                            ->value($this->track->ends_at),

                        Input::make('track.cover_image')
                            ->title('Cover Image URL')
                            ->placeholder('https://example.com/cover.jpg')
                            ->value($this->track->cover_image),

                        Switcher::make('track.is_published')
                            ->title('Published')
                            ->sendTrueOrFalse()
                            ->value($this->track->is_published),

                        Switcher::make('track.is_featured')
                            ->title('Featured')
                            ->sendTrueOrFalse()
                            ->value($this->track->is_featured),
                    ];
                }
            },
        ];
    }

    public function asyncEdit(Request $request)
    {
        $validated = $request->validate([
            'track.section_id' => 'required|exists:sections,id',
            'track.title' => 'required|string|max:255',
            'track.slug' => 'required|string|max:64|unique:tracks,slug,'.$this->track->id,
            'track.description' => 'nullable|string',
            'track.short_description' => 'nullable|string|max:500',
            'track.kind' => 'required|in:standard,quest,seasonal,marathon,sandbox',
            'track.level' => 'required|in:beginner,intermediate,advanced',
            'track.status' => 'required|in:draft,published,archived',
            'track.is_free' => 'nullable|boolean',
            'track.price' => 'nullable|integer|min:0',
            'track.currency' => 'nullable|string|max:3',
            'track.instructor_id' => 'nullable|exists:users,id',
            'track.estimated_hours' => 'nullable|integer|min:0',
            'track.color' => 'nullable|string|max:7|regex:/^#[0-9a-fA-F]{6}$/',
            'track.mechanics' => 'nullable|string',
            'track.published_at' => 'nullable|date',
            'track.starts_at' => 'nullable|date',
            'track.ends_at' => 'nullable|date',
            'track.cover_image' => 'nullable|string|max:500',
            'track.is_published' => 'nullable|boolean',
            'track.is_featured' => 'nullable|boolean',
        ]);

        $this->track->update($validated['track']);

        return redirect()->route('platform.tracks')->with('success', 'Track updated successfully');
    }
}
