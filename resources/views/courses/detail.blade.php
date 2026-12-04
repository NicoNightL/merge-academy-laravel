@extends('layouts.app')

@section('title', '{{ $course->title }} — MergeAcademy')

@section('content')
    <!-- Course Hero -->
    <section class="course-hero">
        <div class="course-hero-container">
            @if ($course->cover_image)
                <img src="{{ asset('storage/' . $course->cover_image) }}" 
                     alt="{{ $course->title }}" 
                     class="course-hero-image">
            @else
                <div class="course-hero-placeholder">
                    <x-bi-code-slash class="course-hero-placeholder-svg" />
                </div>
            @endif
            
            <div class="course-hero-overlay"></div>
            
            <div class="course-hero-content">
                <div class="course-hero-meta">
                    <span class="course-badge course-badge--category">{{ $course->section->title }}</span>
                    <span class="course-badge course-badge--level">{{ ucfirst($course->level) }}</span>
                    @if ($course->is_free)
                        <span class="course-badge course-badge--free">Бесплатно</span>
                    @else
                        <span class="course-badge course-badge--paid">{{ number_format($course->price_minor / 100, 0, ',', ' ') }} ₽</span>
                    @endif
                </div>
                
                <h1 class="course-hero-title">{{ $course->title }}</h1>
                
                <div class="course-hero-stats">
                    <div class="course-stat">
                        <x-bi-clock class="course-stat-icon" />
                        <span>{{ $course->estimated_hours }} часов</span>
                    </div>
                    <div class="course-stat">
                        <x-bi-signal class="course-stat-icon" />
                        <span class="capitalize">{{ $course->level }}</span>
                    </div>
                    <div class="course-stat">
                        <x-bi-collection class="course-stat-icon" />
                        <span>{{ $course->modules_count ?? 0 }} модулей</span>
                    </div>
                    <div class="course-stat">
                        <x-bi-book class="course-stat-icon" />
                        <span>{{ $course->lessons_count ?? 0 }} уроков</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Main Content -->
    <section class="course-main">
        <div class="course-main-container">
            <div class="course-main-grid">
                <!-- Course Info Column -->
                <div class="course-info-column">
                    @if ($course->description)
                        <div class="course-section">
                            <h2 class="course-section-title">О курсе</h2>
                            <div class="course-description prose">
                                {!! $course->description !!}
                            </div>
                        </div>
                    @endif

                    <!-- Requirements -->
                    @if ($course->requirements)
                        <div class="course-section">
                            <h2 class="course-section-title">Что понадобится</h2>
                            <ul class="course-requirements">
                                @foreach (explode('\n', $course->requirements) as $req)
                                    @if (trim($req))
                                        <li><x-bi-check-circle class="req-icon" /> {{ trim($req) }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Learning Outcomes -->
                    @if ($course->learning_outcomes)
                        <div class="course-section">
                            <h2 class="course-section-title">Что вы научитесь</h2>
                            <ul class="course-outcomes">
                                @foreach (explode('\n', $course->learning_outcomes) as $outcome)
                                    @if (trim($outcome))
                                        <li><x-bi-award class="outcome-icon" /> {{ trim($outcome) }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Author Info -->
                    @if ($course->creator)
                        <div class="course-section">
                            <h2 class="course-section-title">Автор курса</h2>
                            <div class="course-author">
                                @if ($course->creator->avatar_url)
                                    <img src="{{ $course->creator->avatar_url }}" alt="{{ $course->creator->name }}" class="course-author-avatar">
                                @else
                                    <div class="course-author-avatar-placeholder">
                                        {{ strtoupper(mb_substr($course->creator->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div class="course-author-info">
                                    <h3 class="course-author-name">{{ $course->creator->name }}</h3>
                                    <p class="course-author-bio">{{ $course->creator->bio ?? 'Опытный преподаватель' }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar with Enrollment -->
                <div class="course-sidebar">
                    <div class="course-enroll-card">
                        <div class="course-enroll-header">
                            @if ($course->is_free)
                                <span class="course-badge course-badge--free-large">Бесплатно</span>
                            @else
                                <div class="course-price">
                                    <span class="course-price-amount">{{ number_format($course->price_minor / 100, 0, ',', ' ') }} ₽</span>
                                </div>
                            @endif
                        </div>

                        @can('enroll', [$course])
                            @if (auth()->check() && $course->isEnrolledBy(auth()->user()))
                                <a href="{{ route('learning.track', $course->track_id) }}" class="btn btn-accent btn-accent--indigo btn-accent--solid btn-full">
                                    <x-bi-play-circle class="btn-icon" /> Продолжить обучение
                                </a>
                            @else
                                <form action="{{ route('enrollments.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="track_id" value="{{ $course->track_id }}">
                                    <button type="submit" class="btn btn-accent btn-accent--yellow btn-accent--solid btn-full">
                                        <x-bi-plus-circle class="btn-icon" /> {{ $course->is_free ? 'Записаться бесплатно' : 'Купить курс' }}
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-accent btn-accent--indigo btn-accent--outline btn-full">
                                <x-bi-box-arrow-in-right class="btn-icon" /> Войти, чтобы записаться
                            </a>
                        @endcan

                        @if (auth()->check() && auth()->user()->hasRole('admin'))
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-accent btn-accent--indigo btn-accent--outline btn-full">
                                <x-bi-pencil class="btn-icon" /> Редактировать
                            </a>
                        @endif

                        <div class="course-enroll-guarantee">
                            <x-bi-shield-check class="guarantee-icon" />
                            <span>Полный доступ навсегда</span>
                        </div>
                    </div>

                    <!-- Course Stats Sidebar -->
                    <div class="course-stats-card">
                        <h3 class="course-stats-title">Информация</h3>
                        <dl class="course-stats-list">
                            <div class="course-stat-item">
                                <dt>Уровень</dt>
                                <dd>{{ ucfirst($course->level) }}</dd>
                            </div>
                            <div class="course-stat-item">
                                <dt>Длительность</dt>
                                <dd>{{ $course->estimated_hours }} часов</dd>
                            </div>
                            <div class="course-stat-item">
                                <dt>Модулей</dt>
                                <dd>{{ $course->modules_count ?? 0 }}</dd>
                            </div>
                            <div class="course-stat-item">
                                <dt>Уроков</dt>
                                <dd>{{ $course->lessons_count ?? 0 }}</dd>
                            </div>
                            <div class="course-stat-item">
                                <dt>Категория</dt>
                                <dd>{{ $course->section->title }}</dd>
                            </div>
                            @if ($course->language)
                                <div class="course-stat-item">
                                    <dt>Язык</dt>
                                    <dd>{{ $course->language }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Modules & Lessons -->
            @if ($course->modules->count() > 0)
                <div class="course-modules-section">
                    <h2 class="course-section-title">Программа курса</h2>
                    <div class="course-modules">
                        @foreach ($course->modules as $moduleIndex => $module)
                            <article class="module-card">
                                <header class="module-header">
                                    <div class="module-number">
                                        <span>{{ $moduleIndex + 1 }}</span>
                                    </div>
                                    <div class="module-header-content">
                                        <h3 class="module-title">{{ $module->title }}</h3>
                                        @if ($module->description)
                                            <p class="module-description">{{ $module->description }}</p>
                                        @endif
                                    </div>
                                    <div class="module-meta">
                                        <span class="module-stat">
                                            <x-bi-book class="module-stat-icon" /> {{ $module->lessons_count ?? 0 }} уроков
                                        </span>
                                        @if ($module->estimated_minutes)
                                            <span class="module-stat">
                                                <x-bi-clock class="module-stat-icon" /> ~{{ $module->estimated_minutes }} мин
                                            </span>
                                        @endif
                                    </div>
                                </header>

                                @if ($module->lessons->count() > 0)
                                    <div class="module-lessons">
                                        @foreach ($module->lessons as $lesson)
                                            <div class="lesson-item {{ !$lesson->is_free && !$lesson->is_preview ? 'lesson-locked' : '' }}">
                                                <div class="lesson-type-icon">
                                                    @switch($lesson->type)
                                                        @case('video')
                                                            <x-bi-play-circle class="lesson-icon lesson-icon--video" />
                                                            @break
                                                        @case('text')
                                                            <x-bi-file-text class="lesson-icon lesson-icon--text" />
                                                            @break
                                                        @case('quiz')
                                                            <x-bi-question-circle class="lesson-icon lesson-icon--quiz" />
                                                            @break
                                                        @case('code_task')
                                                            <x-bi-code-slash class="lesson-icon lesson-icon--code" />
                                                            @break
                                                        @case('assignment')
                                                            <x-bi-journal-text class="lesson-icon lesson-icon--assignment" />
                                                            @break
                                                        @default
                                                            <x-bi-file-earmark class="lesson-icon" />
                                                    @endswitch
                                                </div>
                                                <div class="lesson-content">
                                                    <h4 class="lesson-title">{{ $lesson->title }}</h4>
                                                    @if ($lesson->description)
                                                        <p class="lesson-description">{{ Str::limit(strip_tags($lesson->description), 80) }}</p>
                                                    @endif
                                                    <div class="lesson-meta">
                                                        @if ($lesson->duration_minutes)
                                                            <span class="lesson-duration">
                                                                <x-bi-clock class="lesson-meta-icon" /> {{ $lesson->duration_minutes }} мин
                                                            </span>
                                                        @endif
                                                        <span class="lesson-type-badge">{{ ucfirst(str_replace('_', ' ', $lesson->type)) }}</span>
                                                        @if (!$lesson->is_free && !$lesson->is_preview)
                                                            <x-bi-lock class="lesson-lock-icon" />
                                                        @endif
                                                    </div>
                                                </div>
                                                @if (auth()->check() && $course->isEnrolledBy(auth()->user()))
                                                    <a href="{{ route('learning.lesson', ['track' => $course->track_id, 'lesson' => $lesson]) }}" class="btn btn-lesson">
                                                        <x-bi-play class="btn-icon-sm" />
                                                    </a>
                                                @elseif (auth()->check())
                                                    <span class="btn btn-lesson btn-disabled" title="Запишитесь на курс">
                                                        <x-bi-lock class="btn-icon-sm" />
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="module-empty">Уроки будут добавлены скоро</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="course-modules-section">
                    <div class="course-no-modules">
                        <x-bi-journal-plus class="no-modules-icon" />
                        <h3>Программа в разработке</h3>
                        <p>Структура курса будет доступна после публикации модулей</p>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Module card hover effects
    const modules = document.querySelectorAll('.module-card');
    modules.forEach(module => {
        module.addEventListener('mouseenter', function() {
            this.style.borderColor = 'var(--color-yellow-500)';
        });
        module.addEventListener('mouseleave', function() {
            this.style.borderColor = 'var(--color-slate-700)';
        });
    });

    // Lesson item hover
    const lessons = document.querySelectorAll('.lesson-item:not(.lesson-locked)');
    lessons.forEach(lesson => {
        lesson.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'var(--color-slate-800)';
        });
        lesson.addEventListener('mouseleave', function() {
            this.style.backgroundColor = 'var(--color-slate-900)';
        });
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});
</script>
@endpush