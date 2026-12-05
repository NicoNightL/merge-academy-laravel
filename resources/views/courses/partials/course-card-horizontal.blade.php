<article class="course-card-horizontal">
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
                <span class="course-badge course-badge--free">
                    <x-bi-tag class="course-badge-icon" /> Бесплатно
                </span>
            @else
                <span class="course-badge course-badge--paid">
                    <x-bi-tag class="course-badge-icon" />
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
        <div class="course-card-header">
            <div class="course-card-meta">
                <span class="course-badge course-badge--category">{{ $course->section->title }}</span>
                <span class="course-badge course-badge--level">{{ ucfirst($course->level) }}</span>
                
                @if ($course->status)
                    <span class="course-badge course-badge--status course-badge--status-{{ $course->status }}">
                        {{ ucfirst($course->status) }}
                    </span>
                @endif
            </div>
        </div>
        
        <h3 class="course-card-title">{{ $course->title }}</h3>
        
        @if ($course->short_description)
            <p class="course-card-description">{{ $course->short_description }}</p>
        @elseif ($course->description)
            <p class="course-card-description">{{ Str::limit(strip_tags($course->description), 150) }}</p>
        @endif
        
        <div class="course-card-details">
            <div class="course-card-stats">
                <span class="course-stat">
                    <x-bi-clock class="course-stat-icon" />
                    <span class="course-stat-label">Длительность:</span>
                    <span class="course-stat-value">{{ $course->estimated_hours }} ч</span>
                </span>
                <span class="course-stat">
                    <x-bi-book class="course-stat-icon" />
                    <span class="course-stat-label">Модулей:</span>
                    <span class="course-stat-value">{{ $course->modules_count ?? 0 }}</span>
                </span>
                <span class="course-stat">
                    <x-bi-play-circle class="course-stat-icon" />
                    <span class="course-stat-label">Уроков:</span>
                    <span class="course-stat-value">{{ $course->lessons_count ?? 0 }}</span>
                </span>
            </div>
        </div>
        
        <div class="course-card-footer">
            <div class="course-card-price">
                @if ($course->is_free)
                    <span class="course-price-free">Бесплатно</span>
                @else
                    <span class="course-price-amount">
                        {{ number_format($course->price_minor / 100, 0, ',', ' ') }} ₽
                    </span>
                @endif
            </div>
            
            <a href="{{ route('courses.detail', $course) }}" class="btn btn-accent btn-accent--indigo btn-accent--solid">
                <x-bi-box-arrow-in-right class="btn-icon" /> Подробнее
            </a>
        </div>
    </div>
</article>