@extends('layouts.app')

@section('title', 'Курсы — MergeAcademy')

@section('content')
    <!-- Hero Section -->
    <section class="courses-hero">
        <div class="courses-hero-container">
            <h1 class="courses-hero-title">Каталог курсов</h1>
            <p class="courses-hero-text">Выбери направление, которое тебе интересно, и начни создавать уже сегодня</p>
            
            <!-- Switchers Container -->
            <div class="switchers-container" style="display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center; align-items: center; margin-top: 1.5rem;">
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

                <!-- View Switcher -->
                <div class="view-switcher" role="group" aria-label="Вид отображения">
                    <button 
                        class="view-switcher-btn active" 
                        role="button" 
                        aria-pressed="true"
                        data-view="grid"
                        title="Сетка"
                    >
                        <x-bi-grid-3x3-gap class="view-switcher-icon" />
                    </button>
                    <button 
                        class="view-switcher-btn" 
                        role="button" 
                        aria-pressed="false"
                        data-view="list"
                        title="Список"
                    >
                        <x-bi-list-ul class="view-switcher-icon" />
                    </button>
                </div>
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
                    <div class="courses-grid" id="courses-grid-programming">
                        @foreach ($courses as $course)
                            @if ($course->section->slug === 'programming' || str_contains(strtolower($course->section->title), 'программир'))
                                @include('courses.partials.course-card-grid', ['course' => $course])
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Agriculture Courses Panel -->
                <div class="courses-panel" id="panel-agriculture" role="tabpanel" aria-labelledby="tab-agriculture" hidden>
                    <div class="courses-grid" id="courses-grid-agriculture">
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
    
    // View switcher functionality
    const viewBtns = document.querySelectorAll('.view-switcher-btn');
    const grids = document.querySelectorAll('.courses-grid');
    const section = document.querySelector('.courses-list-section');
    
    viewBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const view = this.dataset.view;
            
            // Update buttons
            viewBtns.forEach(b => {
                b.classList.remove('active');
                b.setAttribute('aria-pressed', 'false');
            });
            this.classList.add('active');
            this.setAttribute('aria-pressed', 'true');
            
            // Update grids and section
            if (view === 'list') {
                section.classList.add('courses-list-view');
            } else {
                section.classList.remove('courses-list-view');
            }
            
            // Save preference
            localStorage.setItem('courses-view', view);
    // Tag expansion functionality
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('card-tag-more')) {
            const tagsContainer = e.target.closest('.card-tags');
            if (!tagsContainer) return;
            
            // Check if already expanded
            if (tagsContainer.classList.contains('expanded')) {
                // Collapse - restore original tags
                const originalTags = tagsContainer.querySelectorAll('.card-tag:not(.expanded-tag)');
                originalTags.forEach(tag => tag.style.display = '');
                tagsContainer.querySelectorAll('.expanded-tag').forEach(tag => tag.remove());
                e.target.textContent = e.target.dataset.expand;
                tagsContainer.classList.remove('expanded');
            } else {
                // Expand - show all tags
                const allTagsData = JSON.parse(tagsContainer.dataset.allTags || '[]');
                const visibleCount = tagsContainer.querySelectorAll('.card-tag').length;
                const hiddenTags = allTagsData.slice(visibleCount);
                
                hiddenTags.forEach(tag => {
                    const span = document.createElement('span');
                    span.className = 'card-tag expanded-tag';
                    span.style.backgroundColor = tag.color;
                    span.style.color = '#0b1622';
                    span.textContent = tag.name;
                    tagsContainer.insertBefore(span, e.target);
                });
                
                e.target.textContent = '−' + hiddenTags.length;
                tagsContainer.classList.add('expanded');
            }
        }
    });
        });
    });
    
    // Restore saved view preference
    const savedView = localStorage.getItem('courses-view');
    if (savedView) {
        const btn = document.querySelector('.view-switcher-btn[data-view="' + savedView + '"]');
        if (btn) {
            btn.click();
        }
    }
    
    // Add hover effect for course cards
    const cards = document.querySelectorAll('.course-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>
@endpush