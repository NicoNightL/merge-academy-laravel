@extends('layouts.app')

@section('title', 'Курсы — MergeAcademy')

@section('content')
    <!-- Hero Section -->
    <section class="courses-hero">
        <div class="courses-hero-container">
            <h1 class="courses-hero-title">Каталог курсов</h1>
            <p class="courses-hero-text">Выбери направление, которое тебе интересно, и начни создавать уже сегодня</p>
        </div>
    </section>

    <!-- Courses Grid Section -->
    <section class="courses-grid-section">
        <div class="courses-grid-container">
            @if ($courses->isEmpty())
                <div class="courses-empty">
                    <div class="courses-empty-icon">
                        <x-bi-journal-bookmark class="courses-empty-svg" />
                    </div>
                    <h2 class="courses-empty-title">Курсов пока нет</h2>
                    <p class="courses-empty-text">Мы работаем над созданием первых курсов. Загляни позже!</p>
                </div>
            @else
                <div class="courses-grid">
                    @foreach ($courses as $course)
                        <article class="course-card">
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
                                
                                <div class="course-card-badges">
                                    @if ($course->is_free)
                                        <span class="course-badge course-badge--free">Бесплатно</span>
                                    @else
                                        <span class="course-badge course-badge--paid">
                                            {{ number_format($course->price_minor / 100, 0, ',', ' ') }} ₽
                                        </span>
                                    @endif
                                    
                                    @if ($course->is_featured)
                                        <span class="course-badge course-badge--featured">
                                            <x-bi-star class="course-badge-icon" /> Рекомендуем
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="course-card-content">
                                <div class="course-card-meta">
                                    <span class="course-badge course-badge--category">{{ $course->section->title }}</span>
                                    <span class="course-badge course-badge--level">{{ ucfirst($course->level) }}</span>
                                </div>
                                
                                <h3 class="course-card-title">{{ $course->title }}</h3>
                                
                                @if ($course->short_description)
                                    <p class="course-card-description">{{ $course->short_description }}</p>
                                @elseif ($course->description)
                                    <p class="course-card-description">{{ Str::limit(strip_tags($course->description), 120) }}</p>
                                @endif
                                
                                <div class="course-card-footer">
                                    <div class="course-card-stats">
                                        <span class="course-stat">
                                            <x-bi-clock class="course-stat-icon" />
                                            {{ $course->estimated_hours }} ч
                                        </span>
                                        <span class="course-stat">
                                            <x-bi-book class="course-stat-icon" />
                                            {{ $course->modules_count ?? 0 }} модулей
                                        </span>
                                        <span class="course-stat">
                                            <x-bi-play-circle class="course-stat-icon" />
                                            {{ $course->lessons_count ?? 0 }} уроков
                                        </span>
                                    </div>
                                    
                                    <a href="{{ route('courses.detail', $course) }}" class="btn btn-accent btn-accent--indigo btn-accent--solid">
                                        <x-bi-arrow-right class="btn-icon" /> Подробнее
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                {{ $courses->links() }}
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effect for course cards
    const cards = document.querySelectorAll('.course-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>
@endpush