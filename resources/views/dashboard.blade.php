@extends('layouts.app')

@section('title', 'Dashboard — MergeAcademy')

@section('content')
<!-- Dashboard Hero -->
<section class="welcome-hero">
    <div class="welcome-hero-container">
        <h1 class="welcome-hero-title">
            Добро пожаловать, {{ auth()->user()->name }}!
        </h1>
        <p class="welcome-hero-text">
            Продолжайте обучение, отслеживайте прогресс и достигайте новых высот.
        </p>
        
        <div class="welcome-hero-actions">
            <a href="{{ route('courses.list') }}" class="btn-accent btn-accent--yellow btn-accent--solid welcome-hero-cta">
                <x-bi-journal-bookmark class="btn-icon" /> Посмотреть курсы
            </a>
            <a href="{{ route('tasks.index') }}" class="btn-accent btn-accent--teal btn-accent--solid welcome-hero-secondary">
                <x-bi-check-lg class="btn-icon" /> Задачи
            </a>
        </div>
    </div>
</section>

<!-- Stats Overview -->
<section class="welcome-platform">
    <div class="welcome-platform-container">
        <header class="welcome-section-header">
            <h2 class="welcome-section-title">Ваша статистика</h2>
            <p class="welcome-section-description">Обзор вашего прогресса на платформе</p>
        </header>

        <div class="welcome-platform-grid">
            <article class="welcome-platform-card">
                <div class="welcome-platform-card-icon">
                    <x-bi-journal-bookmark class="welcome-platform-card-icon-svg" />
                </div>
                <h3 class="welcome-platform-card-title">Мои треки</h3>
                <p class="welcome-platform-card-text" style="font-size: 2.5rem; font-weight: 700; color: #eab308; line-height: 1;">
                    {{ $stats['tracks'] ?? 0 }}
                </p>
            </article>

            <article class="welcome-platform-card">
                <div class="welcome-platform-card-icon">
                    <x-bi-list-task class="welcome-platform-card-icon-svg" />
                </div>
                <h3 class="welcome-platform-card-title">Завершено уроков</h3>
                <p class="welcome-platform-card-text" style="font-size: 2.5rem; font-weight: 700; color: #22c55e; line-height: 1;">
                    {{ $stats['lessons_completed'] ?? 0 }}
                </p>
            </article>

            <article class="welcome-platform-card">
                <div class="welcome-platform-card-icon">
                    <x-bi-lightning class="welcome-platform-card-icon-svg" />
                </div>
                <h3 class="welcome-platform-card-title">XP</h3>
                <p class="welcome-platform-card-text" style="font-size: 2.5rem; font-weight: 700; color: #eab308; line-height: 1;">
                    {{ $stats['xp'] ?? 0 }}
                </p>
            </article>

            <article class="welcome-platform-card">
                <div class="welcome-platform-card-icon">
                    <x-bi-award class="welcome-platform-card-icon-svg" />
                </div>
                <h3 class="welcome-platform-card-title">Достижений</h3>
                <p class="welcome-platform-card-text" style="font-size: 2.5rem; font-weight: 700; color: #a855f7; line-height: 1;">
                    {{ $stats['achievements'] ?? 0 }}
                </p>
            </article>
        </div>
    </div>
</section>

<!-- My Tracks -->
<section class="welcome-features">
    <div class="welcome-platform-container">
        <header class="welcome-section-header">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h2 class="welcome-section-title" style="margin-bottom: 0;">Мои треки</h2>
                    <p class="welcome-section-description" style="margin-top: 0.5rem;">Продолжайте обучение с того места, где остановились</p>
                </div>
                <a href="{{ route('courses.list') }}" class="btn-accent btn-accent--indigo btn-accent--solid" style="padding: 0.75rem 1.5rem; font-size: 1rem;">
                    <x-bi-grid class="btn-icon" /> Все курсы
                </a>
            </div>
        </header>

        @if ($tracks->isEmpty())
            <div class="welcome-platform-grid" style="grid-template-columns: 1fr; max-width: 40rem; margin: 0 auto;">
                <article class="welcome-platform-card" style="text-align: center; padding: 4rem 2rem;">
                    <div class="welcome-platform-card-icon" style="background: linear-gradient(135deg, #64748b 0%, #475569 100%); margin: 0 auto 1.5rem;">
                        <x-bi-journal-x class="welcome-platform-card-icon-svg" style="width: 3rem; height: 3rem;" />
                    </div>
                    <h3 class="welcome-platform-card-title" style="font-size: 1.5rem;">Нет записанных треков</h3>
                    <p class="welcome-platform-card-text" style="font-size: 1rem; max-width: 28rem; margin: 0 auto 2rem;">
                        Начните обучение, записавшись на любой доступный курс из каталога
                    </p>
                    <a href="{{ route('courses.list') }}" class="btn-accent btn-accent--yellow btn-accent--solid" style="padding: 1rem 2rem;">
                        <x-bi-play-circle class="btn-icon" /> Посмотреть курсы
                    </a>
                </article>
            </div>
        @else
            <div class="welcome-platform-grid">
                @foreach ($tracks as $track)
                    <article class="welcome-platform-card" style="text-align: left; display: flex; flex-direction: column; height: 100%;">
                        <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1rem;">
                            <div class="flex-shrink-0" style="width: 4rem; height: 4rem; border-radius: 0.75rem; overflow: hidden; background: #0b1622;">
                                @if ($track->cover_image)
                                    <img src="{{ $track->cover_image }}" alt="{{ $track->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div class="welcome-platform-card-icon" style="width: 100%; height: 100%; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); border-radius: 0.75rem;">
                                        <x-bi-journal-bookmark class="welcome-platform-card-icon-svg" />
                                    </div>
                                @endif
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <h3 class="welcome-platform-card-title" style="text-align: left; margin-bottom: 0.25rem; font-size: 1.125rem;">{{ $track->title }}</h3>
                                <p class="welcome-platform-card-text" style="text-align: left; font-size: 0.875rem; margin-bottom: 0.5rem;">{{ $track->section->title ?? 'Без раздела' }}</p>
                                @if ($track->is_free || $track->price_minor == 0)
                                    <span style="display: inline-block; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 500; background: rgba(34, 197, 83, 0.1); color: #22c55e; border-radius: 9999px;">Бесплатно</span>
                                @else
                                    <span style="display: inline-block; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 500; background: rgba(148, 163, 184, 0.1); color: #94a3b8; border-radius: 9999px;">{{ number_format($track->price_minor / 100, 0, ',', ' ') }} {{ $track->currency }}</span>
                                @endif
                            </div>
                        </div>
                        <div style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #334155;">
                            <a href="{{ route('track.show', $track) }}" class="btn-accent btn-accent--indigo btn-accent--solid" style="width: 100%; justify-content: center; padding: 0.75rem 1.5rem;">
                                <x-bi-play-fill class="btn-icon" /> Продолжить
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Quick Actions -->
<section class="welcome-benefits">
    <div class="welcome-benefits-container">
        <header class="welcome-section-header">
            <h2 class="welcome-section-title">Быстрые действия</h2>
            <p class="welcome-section-description">Что вы можете сделать прямо сейчас</p>
        </header>

        <div class="welcome-benefits-grid">
            <a href="{{ route('courses.list') }}" class="welcome-benefit" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; align-items: center; height: 100%;">
                <div class="welcome-benefit-icon" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                    <x-bi-journal-plus class="welcome-benefit-icon-svg" />
                </div>
                <div class="welcome-benefit-content">
                    <h3 class="welcome-benefit-title">Найти новые курсы</h3>
                    <p class="welcome-benefit-text">Исследуйте каталог доступных треков</p>
                </div>
            </a>

            <a href="{{ route('tasks.index') }}" class="welcome-benefit" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; align-items: center; height: 100%;">
                <div class="welcome-benefit-icon" style="background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);">
                    <x-bi-check-lg class="welcome-benefit-icon-svg" />
                </div>
                <div class="welcome-benefit-content">
                    <h3 class="welcome-benefit-title">Решать задачи</h3>
                    <p class="welcome-benefit-text">Практикуйтесь на интерактивных упражнениях</p>
                </div>
            </a>

            <a href="#" class="welcome-benefit" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; align-items: center; height: 100%;">
                <div class="welcome-benefit-icon" style="background: linear-gradient(135deg, #eab308 0%, #ca8a04 100%);">
                    <x-bi-trophy class="welcome-benefit-icon-svg" />
                </div>
                <div class="welcome-benefit-content">
                    <h3 class="welcome-benefit-title">Достижения</h3>
                    <p class="welcome-benefit-text">Посмотрите свои награды и прогресс</p>
                </div>
            </a>

            <a href="#" class="welcome-benefit" style="text-decoration: none; color: inherit; display: flex; flex-direction: column; align-items: center; height: 100%;">
                <div class="welcome-benefit-icon" style="background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);">
                    <x-bi-gear class="welcome-benefit-icon-svg" />
                </div>
                <div class="welcome-benefit-content">
                    <h3 class="welcome-benefit-title">Настройки</h3>
                    <p class="welcome-benefit-text">Настройте профиль и уведомления</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Continue Learning / Recent Activity -->
@if (!$tracks->isEmpty())
<section class="welcome-audience">
    <div class="welcome-audience-container">
        <header class="welcome-section-header">
            <h2 class="welcome-section-title">Продолжить обучение</h2>
            <p class="welcome-section-description">Вернитесь к последним посещаемым трекам</p>
        </header>

        <div class="welcome-audience-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
            @foreach ($tracks->take(4) as $track)
                <article class="welcome-audience-card" style="text-align: left;">
                    <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1rem;">
                        <div class="flex-shrink-0" style="width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; overflow: hidden; background: #0b1622;">
                            @if ($track->cover_image)
                                <img src="{{ $track->cover_image }}" alt="{{ $track->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div class="welcome-audience-card-icon" style="width: 100%; height: 100%; background: linear-gradient(135deg, #eab308 0%, #ca8a04 100%); border-radius: 0.75rem;">
                                    <x-bi-journal-bookmark class="welcome-audience-card-icon-svg" />
                                </div>
                            @endif
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <h3 class="welcome-audience-card-title" style="text-align: left; margin-bottom: 0.25rem; font-size: 1rem;">{{ $track->title }}</h3>
                            <p class="welcome-audience-card-text" style="text-align: left; font-size: 0.8125rem; margin-bottom: 0.5rem;">{{ $track->section->title ?? 'Без раздела' }}</p>
                            @if ($track->pivot->progress !== null)
                                <div style="height: 0.375rem; background: #334155; border-radius: 9999px; overflow: hidden;">
                                    <div style="height: 100%; width: {{ $track->pivot->progress }}%; background: linear-gradient(135deg, #eab308 0%, #ca8a04 100%); border-radius: 9999px; transition: width 300ms;"></div>
                                </div>
                                <p class="welcome-audience-card-text" style="text-align: left; font-size: 0.75rem; margin-top: 0.25rem;">Прогресс: {{ $track->pivot->progress }}%</p>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('track.show', $track) }}" class="btn-accent btn-accent--indigo btn-accent--solid" style="width: 100%; justify-content: center; padding: 0.75rem 1rem; font-size: 0.9375rem;">
                        <x-bi-play-fill class="btn-icon" /> Продолжить
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="welcome-cta">
    <div class="welcome-cta-container">
        <header class="welcome-section-header">
            <h2 class="welcome-section-title">Хотите создавать курсы?</h2>
            <p class="welcome-section-description">Станьте автором на MergeAcademy и делитесь знаниями с тысячами студентов</p>
        </header>

        <ul class="welcome-cta-features">
            <li class="welcome-cta-feature">
                <div class="welcome-cta-feature-icon">
                    <x-bi-rocket-takeoff class="welcome-cta-feature-icon-svg" />
                </div>
                <div class="welcome-cta-feature-content">
                    <strong class="welcome-cta-feature-title">Визуальный конструктор</strong>
                    <span class="welcome-cta-feature-text">Создавайте курсы без кода: drag-and-drop, превью, версионирование.</span>
                </div>
            </li>

            <li class="welcome-cta-feature">
                <div class="welcome-cta-feature-icon">
                    <x-bi-cpu class="welcome-cta-feature-icon-svg" />
                </div>
                <div class="welcome-cta-feature-content">
                    <strong class="welcome-cta-feature-title">Автопроверка кода</strong>
                    <span class="welcome-cta-feature-text">Judge0 кластер: 25+ языков, кастомные лимиты, sandbox.</span>
                </div>
            </li>

            <li class="welcome-cta-feature">
                <div class="welcome-cta-feature-icon">
                    <x-bi-graph-up class="welcome-cta-feature-icon-svg" />
                </div>
                <div class="welcome-cta-feature-content">
                    <strong class="welcome-cta-feature-title">Аналитика</strong>
                    <span class="welcome-cta-feature-text">Дашборды в реальном времени, экспорт в BI, предиктивная аналитика.</span>
                </div>
            </li>
        </ul>

        <div class="welcome-cta-buttons">
            <a href="{{ route('authorization') }}" class="btn-accent btn-accent--yellow btn-accent--solid welcome-cta-button">
                <x-bi-plus-circle class="btn-icon" /> Стать создателем
            </a>
            <a href="#platform-capabilities" class="btn-accent btn-accent--teal welcome-cta-button welcome-cta-button--secondary">
                <x-bi-info-circle class="btn-icon" /> Узнать подробнее
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
@vite(['resources/js/dashboard.js'])
@endpush
