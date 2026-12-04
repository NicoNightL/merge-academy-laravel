<?php

namespace App\Orchid\Screens\Track;

use App\Models\Catalog\Track;
use App\Orchid\Screens\BaseEditScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Card;
use Orchid\Screen\Screen;

class TrackEditScreen extends BaseEditScreen
{
    public function name(): ?string
    {
        return 'Edit Track';
    }

    public function description(): ?string
    {
        return 'Edit track details';
    }

    protected function getResourceName(): string
    {
        return 'track';
    }

    protected function getResourceRoute(): string
    {
        return 'platform.track';
    }

    protected function getModel(): string
    {
        return Track::class;
    }

    protected function getTitleField(): string
    {
        return 'title';
    }

    protected function getIcon(): string
    {
        return 'fas fa-route';
    }

    public function query(Track $track): iterable
    {
        return [
            'track' => $track->load(['section', 'creator', 'modules']),
        ];
    }

    protected function getFormFields(): iterable
    {
        return [
            // ===== BASIC INFO TAB =====
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('track.title')
                                ->title('Track Title')
                                ->placeholder('Complete Web Development Bootcamp')
                                ->required()
                                ->help('The main title of the track'),

                            Input::make('track.slug')
                                ->title('Slug (URL)')
                                ->placeholder('complete-web-development-bootcamp')
                                ->required()
                                ->help('Unique URL identifier'),

                            Select::make('track.section_id')
                                ->title('Section')
                                ->options(\App\Models\Catalog\Section::pluck('title', 'id')->toArray())
                                ->empty('Select a section')
                                ->required()
                                ->help('Parent section/category'),

                            Input::make('track.sort_order')
                                ->title('Sort Order')
                                ->type('number')
                                ->value(0)
                                ->help('Display order within section'),
                        ];
                    }
                },
                'Basic Information',
                'fas fa-info-circle'
            ),

            // ===== CONTENT TAB =====
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            TextArea::make('track.short_description')
                                ->title('Short Description')
                                ->rows(3)
                                ->placeholder('Brief summary shown in cards and listings...')
                                ->help('Max 500 characters'),

                            TextArea::make('track.description')
                                ->title('Full Description')
                                ->rows(8)
                                ->placeholder('Detailed description with formatting...')
                                ->help('Markdown supported. Shown on track detail page.'),

                            TextArea::make('track.learning_outcomes')
                                ->title('Learning Outcomes')
                                ->rows(5)
                                ->placeholder('- Build modern web applications
- Master React and Node.js
- Deploy to production')
                                ->help('What students will learn'),

                            TextArea::make('track.prerequisites')
                                ->title('Prerequisites')
                                ->rows(3)
                                ->placeholder('- Basic HTML/CSS
- JavaScript fundamentals')
                                ->help('Required knowledge before starting'),
                        ];
                    }
                },
                'Content',
                'fas fa-file-alt'
            ),

            // ===== SETTINGS TAB =====
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Select::make('track.difficulty')
                                ->title('Difficulty Level')
                                ->options([
                                    'beginner' => 'Beginner',
                                    'intermediate' => 'Intermediate',
                                    'advanced' => 'Advanced',
                                    'expert' => 'Expert',
                                ])
                                ->empty('Select difficulty')
                                ->required(),

                            Select::make('track.language')
                                ->title('Language')
                                ->options([
                                    'ru' => 'Russian',
                                    'en' => 'English',
                                ])
                                ->value('ru'),

                            Input::make('track.estimated_hours')
                                ->title('Estimated Hours')
                                ->type('number')
                                ->min(0)
                                ->placeholder('40')
                                ->help('Approximate time to complete'),

                            CheckBox::make('track.is_free')
                                ->title('Free Track')
                                ->value(true)
                                ->sendTrueOrFalse()
                                ->help('No payment required'),

                            Input::make('track.price_minor')
                                ->title('Price (Minor Units)')
                                ->type('number')
                                ->min(0)
                                ->placeholder('499000')
                                ->help('Price in kopecks/cents'),

                            Select::make('track.currency')
                                ->title('Currency')
                                ->options([
                                    'RUB' => 'RUB',
                                    'USD' => 'USD',
                                    'EUR' => 'EUR',
                                ])
                                ->value('RUB'),
                        ];
                    }
                },
                'Settings',
                'fas fa-cog'
            ),

            // ===== PUBLICATION TAB =====
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            CheckBox::make('track.is_published')
                                ->title('Published')
                                ->value(false)
                                ->sendTrueOrFalse()
                                ->help('Visible to students'),

                            CheckBox::make('track.is_featured')
                                ->title('Featured')
                                ->value(false)
                                ->sendTrueOrFalse()
                                ->help('Show on homepage and featured section'),

                            CheckBox::make('track.allow_enrollment')
                                ->title('Allow Enrollment')
                                ->value(true)
                                ->sendTrueOrFalse()
                                ->help('Students can enroll'),

                            DateTimer::make('track.published_at')
                                ->title('Publish Date')
                                ->type('datetime')
                                ->format('Y-m-d H:i')
                                ->help('When to publish'),

                            DateTimer::make('track.enrollment_starts_at')
                                ->title('Enrollment Opens')
                                ->type('datetime')
                                ->format('Y-m-d H:i')
                                ->help('When enrollment becomes available'),

                            DateTimer::make('track.enrollment_ends_at')
                                ->title('Enrollment Closes')
                                ->type('datetime')
                                ->format('Y-m-d H:i')
                                ->help('When enrollment closes (optional)'),
                        ];
                    }
                },
                'Publication',
                'fas fa-calendar-alt'
            ),

            // ===== MEDIA TAB =====
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('track.cover_image')
                                ->title('Cover Image')
                                ->type('file')
                                ->accept('image/*')
                                ->help('Main cover image (recommended 1200x600px)'),

                            Input::make('track.preview_video_url')
                                ->title('Preview Video URL')
                                ->type('url')
                                ->placeholder('https://youtube.com/watch?v=...')
                                ->help('YouTube/Vimeo embed URL for preview'),

                            Input::make('track.thumbnail_image')
                                ->title('Thumbnail')
                                ->type('file')
                                ->accept('image/*')
                                ->help('Small thumbnail for cards (recommended 400x225px)'),
                        ];
                    }
                },
                'Media',
                'fas fa-image'
            ),

            // ===== SEO TAB =====
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('track.meta_title')
                                ->title('Meta Title')
                                ->placeholder('Auto-generated from title if empty')
                                ->help('SEO title tag (max 60 chars)'),

                            TextArea::make('track.meta_description')
                                ->title('Meta Description')
                                ->rows(3)
                                ->placeholder('Auto-generated from short description if empty')
                                ->help('SEO meta description (max 160 chars)'),

                            Input::make('track.meta_keywords')
                                ->title('Meta Keywords')
                                ->placeholder('web development, react, nodejs, programming')
                                ->help('Comma-separated keywords'),
                        ];
                    }
                },
                'SEO',
                'fas fa-search'
            ),

            // ===== STATISTICS TAB (Read-only) =====
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('track.stats.modules_count')
                                ->title('Modules')
                                ->type('number')
                                ->readonly()
                                ->popover('Total modules'),

                            Input::make('track.stats.lessons_count')
                                ->title('Lessons')
                                ->type('number')
                                ->readonly()
                                ->popover('Total lessons'),

                            Input::make('track.stats.enrollments_count')
                                ->title('Total Enrollments')
                                ->type('number')
                                ->readonly()
                                ->popover('All time enrollments'),

                            Input::make('track.stats.active_enrollments')
                                ->title('Active Enrollments')
                                ->type('number')
                                ->readonly()
                                ->popover('Currently active'),

                            Input::make('track.stats.completion_rate')
                                ->title('Completion Rate')
                                ->type('number')
                                ->readonly()
                                ->popover('Percentage of completions')
                                ->suffix('%'),

                            Input::make('track.stats.average_progress')
                                ->title('Average Progress')
                                ->type('number')
                                ->readonly()
                                ->popover('Average student progress')
                                ->suffix('%'),

                            Input::make('track.stats.total_revenue')
                                ->title('Total Revenue')
                                ->type('number')
                                ->readonly()
                                ->popover('Revenue from this track')
                                ->prefix('RUB '),

                            Input::make('track.stats.average_rating')
                                ->title('Average Rating')
                                ->type('number')
                                ->readonly()
                                ->popover('Student ratings')
                                ->suffix('/5'),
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
        $trackId = $this->getModelInstance()?->id;
        return [
            'track.title' => 'required|string|max:255',
            'track.slug' => 'required|string|max:255|unique:tracks,slug,'.$trackId,
            'track.section_id' => 'required|exists:sections,id',
            'track.sort_order' => 'nullable|integer|min:0',
            'track.short_description' => 'nullable|string|max:500',
            'track.description' => 'nullable|string',
            'track.learning_outcomes' => 'nullable|string',
            'track.prerequisites' => 'nullable|string',
            'track.difficulty' => 'required|in:beginner,intermediate,advanced,expert',
            'track.language' => 'nullable|in:ru,en',
            'track.estimated_hours' => 'nullable|integer|min:0',
            'track.is_free' => 'boolean',
            'track.price_minor' => 'nullable|integer|min:0',
            'track.currency' => 'nullable|in:RUB,USD,EUR',
            'track.is_published' => 'boolean',
            'track.is_featured' => 'boolean',
            'track.allow_enrollment' => 'boolean',
            'track.published_at' => 'nullable|date',
            'track.enrollment_starts_at' => 'nullable|date',
            'track.enrollment_ends_at' => 'nullable|date|after_or_equal:track.enrollment_starts_at',
            'track.cover_image' => 'nullable|file|image|max:5120',
            'track.preview_video_url' => 'nullable|url',
            'track.thumbnail_image' => 'nullable|file|image|max:2048',
            'track.meta_title' => 'nullable|string|max:60',
            'track.meta_description' => 'nullable|string|max:160',
            'track.meta_keywords' => 'nullable|string|max:255',
        ];
    }

    protected function beforeSave(array $data): array
    {
        // Ensure unique slug
        $slug = $data['track']['slug'];
        $counter = 1;
        $trackId = $this->getModelInstance()?->id;
        while (Track::where('slug', $slug)->where('id', '!=', $trackId)->exists()) {
            $slug = $data['track']['slug'].'-'.$counter++;
        }
        $data['track']['slug'] = $slug;

        return $data;
    }
}
