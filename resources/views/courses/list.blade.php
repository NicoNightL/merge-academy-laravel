@extends('layouts.app')

@section('title', 'Курсы — MergeAcademy')

@section('content')
    <!-- Hero Section -->
    <section class="courses-hero">
        <div class="courses-hero-container">
            <h1 class="courses-hero-title">Каталог курсов</h1>
            <p class="courses-hero-text">Выбери направление, которое тебе интересно, и начни создавать уже сегодня</p>
            
            <!-- Category Switcher -->
            <div class="category-switcher" role="tablist" aria-label="Категория курсов">
                <button 
                    class="category-switcher-btn active" 
                    role="tab" 
                    aria-selected="true" 
                    aria-controls="panel-programming"
                    id="tab-programming"
                    data-category="programming"
                >
                    <x-bi-cpu class="category-switcher-icon" />
                    Программирование
                </button>
                <button 
                    class="category-switcher-btn" 
                    role="tab" 
                    aria-selected="false" 
                    aria-controls="panel-agriculture"
                    id="tab-agriculture"
                    data-category="agriculture"
                >
                    <x-bi-flower1 class="category-switcher-icon" />
                    Сельское хозяйство
                </button>
            </div>
        </div>
    </section>

    <!-- Courses Grid Section -->
    <section class="courses-list-section">
        <div class="courses-list-container">
            @if ($courses->isEmpty())
                <div class="courses-empty">
                    <div class="courses-empty-icon">
                        <x-bi-journal-bookmark class="courses-empty-svg" />
                    </div>
                    <h2 class="courses-empty-title">Курсов пока нет</h2>
                    <p class="courses-empty-text">Мы работаем над созданием первых курсов. Загляни позже!</p>
                </div>
            @else
                <!-- Programming Courses Panel -->
                <div class="courses-panel active" id="panel-programming" role="tabpanel" aria-labelledby="tab-programming">
                    <div class="courses-grid">
                        @foreach ($courses as $course)
                            @if ($course->section->slug === 'programming' || str_contains(strtolower($course->section->title), 'программир'))
                                @include('courses.partials.course-card-grid', ['course' => $course])
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Agriculture Courses Panel -->
                <div class="courses-panel" id="panel-agriculture" role="tabpanel" aria-labelledby="tab-agriculture" hidden>
                    <div class="courses-grid">
                        @foreach ($courses as $course)
                            @if ($course->section->slug === 'agriculture' || str_contains(strtolower($course->section->title), 'сельск') || str_contains(strtolower($course->section->title), 'фермер'))
                                @include('courses.partials.course-card-grid', ['course' => $course])
                            @endif
                        @endforeach
                    </div>
                </div>

                @if ($courses->hasPages())
                    <!-- Pagination -->
                    <div class="pagination-wrapper">
                        {{ $courses->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Category switcher functionality
    const tabs = document.querySelectorAll('.category-switcher-btn');
    const panels = document.querySelectorAll('.courses-panel');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const category = this.dataset.category;
            
            // Update tabs
            tabs.forEach(t => {
                t.classList.remove('active');
                t.setAttribute('aria-selected', 'false');
            });
            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');
            
            // Update panels
            panels.forEach(panel => {
                panel.hidden = true;
                panel.classList.remove('active');
            });
            const activePanel = document.getElementById('panel-' + category);
            if (activePanel) {
                activePanel.hidden = false;
                activePanel.classList.add('active');
            }
        });
    });
    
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