@php
    $myTracks = $tracks; // Tracks where user is creator
    $publishedTracks = $myTracks->filter(fn($t) => $t->is_published);
    $draftTracks = $myTracks->filter(fn($t) => !$t->is_published);
@endphp

<!-- Creator Stats -->
<section class="dashboard-stats">
    <div class="dashboard-stats-grid">
        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--tracks">
                <x-bi-journal-bookmark class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $myTracks->count() }}</p>
                <p class="dashboard-stat-label">Моих курсов</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--published">
                <x-bi-globe class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $publishedTracks->count() }}</p>
                <p class="dashboard-stat-label">Опубликовано</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--drafts">
                <x-bi-file-earmark-text class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $draftTracks->count() }}</p>
                <p class="dashboard-stat-label">Черновики</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--students">
                <x-bi-people class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $myTracks->sum('enrollments_count') ?? 0 }}</p>
                <p class="dashboard-stat-label">Студентов</p>
            </div>
        </article>
    </div>
</section>

<!-- My Courses -->
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Мои курсы</h2>
            <p class="dashboard-section-subtitle">Управляйте своими курсами и контентом</p>
        </div>
        <a href="#" class="dashboard-section-link">
            <x-bi-plus-circle class="dashboard-section-link-icon" /> Создать курс
        </a>
    </header>

    @if ($myTracks->isEmpty())
        <div class="dashboard-empty">
            <div class="dashboard-empty-icon">
                <x-bi-journal-plus class="dashboard-empty-icon-svg" />
            </div>
            <h3 class="dashboard-empty-title">У вас пока нет курсов</h3>
            <p class="dashboard-empty-text">Создайте свой первый курс и начните делиться знаниями</p>
            <a href="#" class="dashboard-empty-action">
                <x-bi-plus-circle class="dashboard-empty-action-icon" /> Создать курс
            </a>
        </div>
    @else
        <div class="dashboard-tracks-grid">
            @foreach ($myTracks as $track)
                <article class="dashboard-track-card dashboard-track-card--creator">
                    <div class="dashboard-track-image-wrapper">
                        @if ($track->cover_image)
                            <img src="{{ $track->cover_image }}" alt="{{ $track->title }}" class="dashboard-track-image">
                        @else
                            <div class="dashboard-track-placeholder">
                                <x-bi-journal-bookmark class="dashboard-track-placeholder-icon" />
                            </div>
                        @endif
                        <div class="dashboard-track-status">
                            @if ($track->is_published)
                                <span class="dashboard-status dashboard-status--published">
                                    <x-bi-check-circle class="dashboard-status-icon" /> Опубликован
                                </span>
                            @else
                                <span class="dashboard-status dashboard-status--draft">
                                    <x-bi-hourglass class="dashboard-status-icon" /> Черновик
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="dashboard-track-content">
                        <h3 class="dashboard-track-title">{{ $track->title }}</h3>
                        <p class="dashboard-track-category">{{ $track->section->title ?? 'Без раздела' }}</p>
                        
                        <div class="dashboard-track-meta">
                            <span class="dashboard-track-meta-item">
                                <x-bi-people class="dashboard-track-meta-icon" /> {{ $track->enrollments_count ?? 0 }} студентов
                            </span>
                            <span class="dashboard-track-meta-item">
                                <x-bi-journal-text class="dashboard-track-meta-icon" /> {{ $track->modules_count ?? 0 }} модулей
                            </span>
                            <span class="dashboard-track-meta-item">
                                <x-bi-calendar class="dashboard-track-meta-icon" /> {{ $track->updated_at->diffForHumans() }}
                            </span>
                        </div>

                        <div class="dashboard-track-actions">
                            <a href="#" class="dashboard-track-action">
                                <x-bi-pencil class="dashboard-track-action-icon" /> Редактировать
                            </a>
                            @if ($track->is_published)
                                <a href="#" class="dashboard-track-action dashboard-track-action--outline">
                                    <x-bi-eye class="dashboard-track-action-icon" /> Просмотр
                                </a>
                            @else
                                <a href="#" class="dashboard-track-action dashboard-track-action--primary">
                                    <x-bi-globe class="dashboard-track-action-icon" /> Опубликовать
                                </a>
                            @endif
                            <a href="#" class="dashboard-track-action dashboard-track-action--outline">
                                <x-bi-graph-up class="dashboard-track-action-icon" /> Аналитика
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<!-- Quick Actions for Creator -->
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Быстрые действия</h2>
            <p class="dashboard-section-subtitle">Основные инструменты автора</p>
        </div>
    </header>

    <div class="dashboard-actions-grid">
        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--create">
                <x-bi-plus-circle class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Создать курс</h3>
            <p class="dashboard-action-text">Начните новый курс с нуля</p>
        </a>

        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--modules">
                <x-bi-collection class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Модули и уроки</h3>
            <p class="dashboard-action-text">Структурируйте контент курса</p>
        </a>

        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--tasks">
                <x-bi-terminal class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Задания и тесты</h3>
            <p class="dashboard-action-text">Добавьте практические задания</p>
        </a>

        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--analytics">
                <x-bi-bar-chart class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Аналитика курсов</h3>
            <p class="dashboard-action-text">Отслеживайте прогресс студентов</p>
        </a>
    </div>
</section>
