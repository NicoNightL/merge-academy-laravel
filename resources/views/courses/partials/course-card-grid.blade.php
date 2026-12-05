@php
    $status = $course->is_published ? 'available' : 'unavailable';
    $difficultyClass = match($course->level) {
        'beginner' => 'beginner',
        'intermediate' => 'intermediate',
        'advanced' => 'advanced',
        default => 'beginner'
    };
@endphp

<article class="course-card {{ $status }}" data-course-id="{{ $course->id }}">
    {{-- Admin Controls --}}
    @if (auth()->check() && auth()->user()->hasRole('admin'))
        <div class="admin-course-controls">
            <button class="btn-edit" data-course-id="{{ $course->id }}" title="Редактировать">
                <x-bi-pencil-square class="admin-btn-icon" />
            </button>
            <button class="btn-delete" data-course-id="{{ $course->id }}" title="Удалить">
                <x-bi-trash class="admin-btn-icon" />
            </button>
        </div>
    @endif

    {{-- Status Badge --}}
    <div class="card-status status-{{ $status }}">
        <span>{{ $status === 'available' ? 'Доступен' : 'Недоступен' }}</span>
    </div>

    {{-- Card Image --}}
    <div class="course-card-image-wrapper">
        @if ($course->cover_image)
            <img src="{{ asset('storage/' . $course->cover_image) }}"
                 alt="{{ $course->title }}"
                 class="course-card-image">
        @else
            <div class="course-card-image-placeholder">
                <x-bi-code-slash class="course-card-placeholder-svg" />
            </div>
        @endif
    </div>

    <div class="course-card-content">
        <h2 class="course-card-title">{{ $course->title }}</h2>

        @if ($course->short_description)
            <p class="course-card-description">{{ $course->short_description }}</p>
        @elseif ($course->description)
            <p class="course-card-description">{{ Str::limit(strip_tags($course->description), 120) }}</p>
        @endif

        <div class="card-meta">
            {{-- Duration --}}
            <div class="card-duration">
                <h3>Продолжительность</h3>
                <p>
                    <x-bi-clock class="card-meta-icon" />
                    <span>{{ $course->estimated_hours }} час{{ $course->estimated_hours > 1 ? 'а' : '' }}</span>
                </p>
            </div>

            {{-- Difficulty --}}
            <div class="card-difficulty">
                <h3>Сложность</h3>
                <p>
                    <span class="difficulty-badge {{ $difficultyClass }}">
                        {{ ucfirst($course->level) }}
                    </span>
                </p>
            </div>

            {{-- Price --}}
            <div class="card-price">
                <h3>Стоимость</h3>
                <p>
                    <x-bi-coin class="card-meta-icon" />
                    <span class="text-price">
                        @if ($course->is_free)
                            Бесплатно
                        @else
                            {{ number_format($course->price_minor / 100, 0, ',', ' ') }} ₽
                        @endif
                    </span>
                </p>
            </div>

            {{-- Progress (if enrolled) --}}
            @if (auth()->check() && $course->enrollment)
                <div class="card-progress">
                    <div class="progress-container">
                        <div class="progress-bar" style="width: {{ $course->enrollment->progress ?? 0 }}%"></div>
                    </div>
                    <div class="progress-text">
                        Пройдено: {{ $course->enrollment->progress ?? 0 }}%
                    </div>
                </div>
            @endif

            {{-- Action Button --}}
            @if ($status === 'available')
                <div class="card-button-container">
                    @if (auth()->check() && $course->enrollment)
                        <a href="{{ route('courses.detail', $course) }}" class="btn btn-card">
                            <x-bi-play class="btn-icon" />
                            {{ $course->enrollment->status === 'active' ? 'Продолжить' : 'Начать' }}
                        </a>
                    @else
                        <a href="{{ route('courses.detail', $course) }}" class="btn btn-card">
                            <x-bi-play class="btn-icon" /> Начать
                        </a>
                    @endif
                </div>
            @elseif (auth()->check() && auth()->user()->hasRole('admin'))
                <div class="card-button-container">
                    <a href="{{ route('courses.detail', $course) }}" class="btn btn-card allow-click">
                        <x-bi-play class="btn-icon" />
                        {{ $course->enrollment && $course->enrollment->status === 'active' ? 'Продолжить' : 'Начать' }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Flare Effect --}}
    @if ($status === 'available')
        <span class="flare"></span>
    @endif
</article>
