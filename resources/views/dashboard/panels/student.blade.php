@php
    $activeTracks = $tracks->filter(fn($t) => $t->pivot->progress > 0 && $t->pivot->progress < 100);
    $completedTracks = $tracks->filter(fn($t) => $t->pivot->progress == 100);
@endphp

<!-- Stats Overview -->
<section class="dashboard-stats">
    <div class="dashboard-stats-grid">
        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--tracks">
                <x-bi-journal-bookmark class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $stats['tracks'] ?? 0 }}</p>
                <p class="dashboard-stat-label">Мои треки</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--lessons">
                <x-bi-list-task class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $stats['lessons_completed'] ?? 0 }}</p>
                <p class="dashboard-stat-label">Завершено уроков</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--xp">
                <x-bi-lightning class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $stats['xp'] ?? 0 }}</p>
                <p class="dashboard-stat-label">XP</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--achievements">
                <x-bi-award class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $stats['achievements'] ?? 0 }}</p>
                <p class="dashboard-stat-label">Достижений</p>
            </div>
        </article>
    </div>
</section>

<!-- Continue Learning -->
@if (!$activeTracks->isEmpty())
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Продолжить обучение</h2>
            <p class="dashboard-section-subtitle">Вернитесь к трекам, которые вы уже начали</p>
        </div>
    </header>

    <div class="dashboard-tracks-grid">
        @foreach ($activeTracks as $track)
            <article class="dashboard-track-card">
                <div class="dashboard-track-image-wrapper">
                    @if ($track->cover_image)
                        <img src="{{ $track->cover_image }}" alt="{{ $track->title }}" class="dashboard-track-image">
                    @else
                        <div class="dashboard-track-placeholder">
                            <x-bi-journal-bookmark class="dashboard-track-placeholder-icon" />
                        </div>
                    @endif
                    <div class="dashboard-track-progress-ring" style="--progress: {{ $track->pivot->progress ?? 0 }}%">
                        <span class="dashboard-track-progress-text">{{ $track->pivot->progress ?? 0 }}%</span>
                    </div>
                </div>
                <div class="dashboard-track-content">
                    <h3 class="dashboard-track-title">{{ $track->title }}</h3>
                    <p class="dashboard-track-category">{{ $track->section->title ?? 'Без раздела' }}</p>
                    <div class="dashboard-track-progress-bar">
                        <div class="dashboard-track-progress-fill" style="width: {{ $track->pivot->progress ?? 0 }}%"></div>
                    </div>
                    <a href="{{ route('track.show', $track) }}" class="dashboard-track-continue">
                        <x-bi-play-fill class="dashboard-track-continue-icon" /> Продолжить
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif

<!-- My Tracks -->
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Все мои треки</h2>
            <p class="dashboard-section-subtitle">Полный список записанных курсов</p>
        </div>
        <a href="{{ route('courses.list') }}" class="dashboard-section-link">
            <x-bi-grid class="dashboard-section-link-icon" /> Все курсы
        </a>
    </header>

    @if ($tracks->isEmpty())
        <div class="dashboard-empty">
            <div class="dashboard-empty-icon">
                <x-bi-journal-x class="dashboard-empty-icon-svg" />
            </div>
            <h3 class="dashboard-empty-title">Нет записанных треков</h3>
            <p class="dashboard-empty-text">Начните обучение, записавшись на любой доступный курс из каталога</p>
            <a href="{{ route('courses.list') }}" class="dashboard-empty-action">
                <x-bi-play-circle class="dashboard-empty-action-icon" /> Посмотреть курсы
            </a>
        </div>
    @else
        <div class="dashboard-tracks-grid">
            @foreach ($tracks as $track)
                <article class="dashboard-track-card">
                    <div class="dashboard-track-image-wrapper">
                        @if ($track->cover_image)
                            <img src="{{ $track->cover_image }}" alt="{{ $track->title }}" class="dashboard-track-image">
                        @else
                            <div class="dashboard-track-placeholder">
                                <x-bi-journal-bookmark class="dashboard-track-placeholder-icon" />
                            </div>
                        @endif
                        @if ($track->pivot->progress !== null)
                            <div class="dashboard-track-progress-ring" style="--progress: {{ $track->pivot->progress }}%">
                                <span class="dashboard-track-progress-text">{{ $track->pivot->progress }}%</span>
                            </div>
                        @endif
                    </div>
                    <div class="dashboard-track-content">
                        <h3 class="dashboard-track-title">{{ $track->title }}</h3>
                        <p class="dashboard-track-category">{{ $track->section->title ?? 'Без раздела' }}</p>
                        @if ($track->is_free || $track->price_minor == 0)
                            <span class="dashboard-track-badge dashboard-track-badge--free">Бесплатно</span>
                        @else
                            <span class="dashboard-track-badge dashboard-track-badge--paid">{{ number_format($track->price_minor / 100, 0, ',', ' ') }} {{ $track->currency }}</span>
                        @endif
                        @if ($track->pivot->progress !== null)
                            <div class="dashboard-track-progress-bar">
                                <div class="dashboard-track-progress-fill" style="width: {{ $track->pivot->progress }}%"></div>
                            </div>
                        @endif
                        <a href="{{ route('track.show', $track) }}" class="dashboard-track-continue">
                            @if ($track->pivot->progress === 100)
                                <x-bi-arrow-repeat class="dashboard-track-continue-icon" /> Пройти снова
                            @elseif ($track->pivot->progress > 0)
                                <x-bi-play-fill class="dashboard-track-continue-icon" /> Продолжить
                            @else
                                <x-bi-play-circle class="dashboard-track-continue-icon" /> Начать
                            @endif
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<!-- Quick Actions -->
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Быстрые действия</h2>
            <p class="dashboard-section-subtitle">Что вы можете сделать прямо сейчас</p>
        </div>
    </header>

    <div class="dashboard-actions-grid">
        <a href="{{ route('courses.list') }}" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--courses">
                <x-bi-journal-plus class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Найти новые курсы</h3>
            <p class="dashboard-action-text">Исследуйте каталог доступных треков</p>
        </a>

        <a href="{{ route('tasks.index') }}" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--tasks">
                <x-bi-check-lg class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Решать задачи</h3>
            <p class="dashboard-action-text">Практикуйтесь на интерактивных упражнениях</p>
        </a>

        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--achievements">
                <x-bi-trophy class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Достижения</h3>
            <p class="dashboard-action-text">Посмотрите свои награды и прогресс</p>
        </a>

        <a href="{{ route('settings') }}" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--settings">
                <x-bi-gear class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Настройки</h3>
            <p class="dashboard-action-text">Настройте профиль и уведомления</p>
        </a>
    </div>
</section>

<!-- Become Creator CTA -->
<section class="dashboard-cta">
    <div class="dashboard-cta-content">
        <div class="dashboard-cta-text">
            <h2 class="dashboard-cta-title">Хотите создавать курсы?</h2>
            <p class="dashboard-cta-description">Станьте автором на MergeAcademy и делитесь знаниями с тысячами студентов</p>
        </div>
        
        <ul class="dashboard-cta-features">
            <li class="dashboard-cta-feature">
                <div class="dashboard-cta-feature-icon">
                    <x-bi-rocket-takeoff class="dashboard-cta-feature-icon-svg" />
                </div>
                <div class="dashboard-cta-feature-content">
                    <strong class="dashboard-cta-feature-title">Визуальный конструктор</strong>
                    <span class="dashboard-cta-feature-text">Создавайте курсы без кода: drag-and-drop, превью, версионирование.</span>
                </div>
            </li>

            <li class="dashboard-cta-feature">
                <div class="dashboard-cta-feature-icon">
                    <x-bi-cpu class="dashboard-cta-feature-icon-svg" />
                </div>
                <div class="dashboard-cta-feature-content">
                    <strong class="dashboard-cta-feature-title">Автопроверка кода</strong>
                    <span class="dashboard-cta-feature-text">Judge0 кластер: 25+ языков, кастомные лимиты, sandbox.</span>
                </div>
            </li>

            <li class="dashboard-cta-feature">
                <div class="dashboard-cta-feature-icon">
                    <x-bi-graph-up class="dashboard-cta-feature-icon-svg" />
                </div>
                <div class="dashboard-cta-feature-content">
                    <strong class="dashboard-cta-feature-title">Аналитика</strong>
                    <span class="dashboard-cta-feature-text">Дашборды в реальном времени, экспорт в BI, предиктивная аналитика.</span>
                </div>
            </li>
        </ul>

        <div class="dashboard-cta-buttons">
            <a href="{{ route('authorization') }}" class="dashboard-cta-button dashboard-cta-button--primary">
                <x-bi-plus-circle class="dashboard-cta-button-icon" /> Стать создателем
            </a>
        </div>
    </div>
</section>
