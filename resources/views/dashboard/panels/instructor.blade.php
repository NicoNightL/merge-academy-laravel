@php
    // Curator sees courses they curate
    $curatedTracks = $tracks; // Tracks where user is curator
    $pendingReviews = $curatedTracks->filter(fn($t) => !$t->is_published);
    $activeCurations = $curatedTracks->filter(fn($t) => $t->is_published);
@endphp

<!-- Curator Stats -->
<section class="dashboard-stats">
    <div class="dashboard-stats-grid">
        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--curated">
                <x-bi-collection class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $curatedTracks->count() }}</p>
                <p class="dashboard-stat-label">Курируемых курсов</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--pending">
                <x-bi-clock-history class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $pendingReviews->count() }}</p>
                <p class="dashboard-stat-label">На ревью</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--active">
                <x-bi-check-circle class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $activeCurations->count() }}</p>
                <p class="dashboard-stat-label">Активных</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--students">
                <x-bi-people class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $curatedTracks->sum('enrollments_count') ?? 0 }}</p>
                <p class="dashboard-stat-label">Студентов</p>
            </div>
        </article>
    </div>
</section>

<!-- Courses to Review -->
@if (!$pendingReviews->isEmpty())
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Требуют ревью</h2>
            <p class="dashboard-section-subtitle">Курсы, ожидающие вашей проверки перед публикацией</p>
        </div>
    </header>

    <div class="dashboard-tracks-grid">
        @foreach ($pendingReviews as $track)
            <article class="dashboard-track-card dashboard-track-card--curator">
                <div class="dashboard-track-image-wrapper">
                    @if ($track->cover_image)
                        <img src="{{ $track->cover_image }}" alt="{{ $track->title }}" class="dashboard-track-image">
                    @else
                        <div class="dashboard-track-placeholder">
                            <x-bi-journal-bookmark class="dashboard-track-placeholder-icon" />
                        </div>
                    @endif>
                    <div class="dashboard-track-status">
                        <span class="dashboard-status dashboard-status--review">
                            <x-bi-search class="dashboard-status-icon" /> На ревью
                        </span>
                    </div>
                </div>
                <div class="dashboard-track-content">
                    <h3 class="dashboard-track-title">{{ $track->title }}</h3>
                    <p class="dashboard-track-category">{{ $track->section->title ?? 'Без раздела' }}</p>
                    
                    <div class="dashboard-track-meta">
                        <span class="dashboard-track-meta-item">
                            <x-bi-person class="dashboard-track-meta-icon" /> Автор: {{ $track->creator->name ?? 'Неизвестен' }}
                        </span>
                        <span class="dashboard-track-meta-item">
                            <x-bi-journal-text class="dashboard-track-meta-icon" /> {{ $track->modules_count ?? 0 }} модулей
                        </span>
                    </div>

                    <div class="dashboard-track-actions">
                        <a href="#" class="dashboard-track-action dashboard-track-action--primary">
                            <x-bi-search class="dashboard-track-action-icon" /> Проверить
                        </a>
                        <a href="#" class="dashboard-track-action dashboard-track-action--outline">
                            <x-bi-eye class="dashboard-track-action-icon" /> Просмотр
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif

<!-- Active Curations -->
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Активные курирования</h2>
            <p class="dashboard-section-subtitle">Курсы, которые вы курируете</p>
        </div>
    </header>

    @if ($activeCurations->isEmpty())
        <div class="dashboard-empty">
            <div class="dashboard-empty-icon">
                <x-bi-collection class="dashboard-empty-icon-svg" />
            </div>
            <h3 class="dashboard-empty-title">Нет активных курирований</h3>
            <p class="dashboard-empty-text">Вам будут назначены курсы для курирования администрацией</p>
        </div>
    @else
        <div class="dashboard-tracks-grid">
            @foreach ($activeCurations as $track)
                <article class="dashboard-track-card dashboard-track-card--curator">
                    <div class="dashboard-track-image-wrapper">
                        @if ($track->cover_image)
                            <img src="{{ $track->cover_image }}" alt="{{ $track->title }}" class="dashboard-track-image">
                        @else
                            <div class="dashboard-track-placeholder">
                                <x-bi-journal-bookmark class="dashboard-track-placeholder-icon" />
                            </div>
                        @endif>
                        <div class="dashboard-track-status">
                            <span class="dashboard-status dashboard-status--published">
                                <x-bi-check-circle class="dashboard-status-icon" /> Активен
                            </span>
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
                                <x-bi-graph-up class="dashboard-track-meta-icon" /> Завершение: {{ $track->completion_rate ?? 0 }}%
                            </span>
                        </div>

                        <div class="dashboard-track-actions">
                            <a href="#" class="dashboard-track-action dashboard-track-action--outline">
                                <x-bi-eye class="dashboard-track-action-icon" /> Просмотр
                            </a>
                            <a href="#" class="dashboard-track-action dashboard-track-action--outline">
                                <x-bi-graph-up class="dashboard-track-action-icon" /> Аналитика
                            </a>
                            <a href="#" class="dashboard-track-action dashboard-track-action--outline">
                                <x-bi-chat-dots class="dashboard-track-action-icon" /> Обратная связь
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<!-- Quick Actions for Curator -->
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Быстрые действия</h2>
            <p class="dashboard-section-subtitle">Инструменты куратора</p>
        </div>
    </header>

    <div class="dashboard-actions-grid">
        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--review">
                <x-bi-search class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Проверить курсы</h3>
            <p class="dashboard-action-text">Ревью курсов на публикацию</p>
        </a>

        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--feedback">
                <x-bi-chat-dots class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Обратная связь</h3>
            <p class="dashboard-action-text">Комментарии для авторов</p>
        </a>

        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--analytics">
                <x-bi-bar-chart class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Аналитика групп</h3>
            <p class="dashboard-action-text">Прогресс курируемых групп</p>
        </a>

        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--reports">
                <x-bi-file-earmark-text class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Отчеты</h3>
            <p class="dashboard-action-text">Генерация отчетов по курсам</p>
        </a>
    </div>
</section>
