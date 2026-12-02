@extends('layouts.app')

@section('title', '$course->title — MergeAcademy')

@section('content')
<div class="course-details-wrapper max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Course Header -->
    <div class="course-header bg-slate-900/50 backdrop-blur-lg border border-slate-700/50 rounded-2xl p-8 mb-8">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-3">
                    <span class="badge badge-primary px-3 py-1 rounded-full text-sm font-medium">{{ $course->section->title }}</span>
                    <span class="badge badge-secondary px-3 py-1 rounded-full text-sm font-medium capitalize">{{ $course->level }}</span>
                    @if ($course->is_free)
                        <span class="badge badge-free px-3 py-1 rounded-full text-sm font-medium">Бесплатно</span>
                    @else
                        <span class="badge badge-paid px-3 py-1 rounded-full text-sm font-medium">{{ number_format($course->price_minor / 100, 0, ',', ' ') }} ₽</span>
                    @endif
                </div>
                
                <h1 class="text-3xl font-bold mb-3 pr-20">{{ $course->title }}</h1>
                
                <div class="course-meta flex flex-wrap gap-3 mb-6">
                    <div class="meta-item bg-white/10 px-4 py-2 rounded-lg flex items-center gap-2 text-sm">
                        <i class="fa-solid fa-clock text-indigo-400"></i>
                        <span>{{ $course->estimated_hours }} часов</span>
                    </div>
                    <div class="meta-item bg-white/10 px-4 py-2 rounded-lg flex items-center gap-2 text-sm">
                        <i class="fa-solid fa-signal text-indigo-400"></i>
                        <span class="capitalize">{{ $course->level }}</span>
                    </div>
                    <div class="meta-item bg-white/10 px-4 py-2 rounded-lg flex items-center gap-2 text-sm">
                        <i class="fa-solid fa-layer-group text-indigo-400"></i>
                        <span>{{ $course->modules_count ?? 0 }} модулей</span>
                    </div>
                    <div class="meta-item bg-white/10 px-4 py-2 rounded-lg flex items-center gap-2 text-sm">
                        <i class="fa-solid fa-book-open text-indigo-400"></i>
                        <span>{{ $course->lessons_count ?? 0 }} уроков</span>
                    </div>
                </div>
            </div>
            
            <div class="flex flex-wrap gap-3">
                @can('enroll', [$course])
                    <form action="{{ route('enrollments.store') }}" method="POST" class="w-full md:w-auto">
                        @csrf
                        <input type="hidden" name="track_id" value="{{ $course->track_id }}">
                        <button type="submit" class="btn btn-primary btn-lg px-8 py-3 w-full md:w-auto">
                            <i class="fa-solid fa-play mr-2"></i> {{ auth()->check() && $course->isEnrolledBy(auth()->user()) ? 'Продолжить обучение' : ($course->is_free ? 'Записаться бесплатно' : 'Купить за ' . number_format($course->price_minor / 100, 0, ',', ' ') . ' ₽') }}
                        </button>
                    </form>
                @elsecan('enroll', [$course])
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-8 py-3 w-full md:w-auto">
                        <i class="fa-solid fa-lock mr-2"></i> Войти, чтобы записаться
                    </a>
                @endcan
                
                @can('update', $course)
                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-secondary px-6 py-3">
                        <i class="fa-solid fa-pen mr-2"></i> Редактировать
                    </a>
                @endcan
            </div>
        </div>
        
        <div class="flex items-center gap-3 mb-4">
            @if ($course->description)
                <div class="prose prose-invert max-w-none text-slate-300">
                    <p class="text-lg leading-relaxed">{{ $course->description }}</p>
                </div>
            @endif
        </div>
        
        <!-- Course Modules -->
        <div class="space-y-6">
            @foreach ($course->modules as $moduleIndex => $module)
                <div class="section bg-slate-900/50 backdrop-blur-lg border border-slate-700/50 rounded-xl p-6 group hover:border-indigo-500/30 hover:shadow-lg hover:shadow-indigo-500/10 transition-all duration-300">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-sm font-semibold text-indigo-400 bg-indigo-600/20 px-3 py-1 rounded-full">Модуль {{ $moduleIndex + 1 }}</span>
                                <h2 class="text-xl font-bold text-white">{{ $module->title }}</h2>
                            </div>
                            @if ($module->description)
                                <p class="text-slate-400 text-sm">{{ $module->description }}</p>
                            @endif
                        </div>
                        <div class="flex-shrink-0">
                            <span class="badge badge-primary px-3 py-1 rounded-full text-sm font-medium">{{ $module->lessons_count ?? 0 }} уроков</span>
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        @foreach ($module->lessons as $lessonIndex => $lesson)
                            <div class="lesson-item flex items-center justify-between p-4 bg-slate-800/50 rounded-lg border border-slate-700/50 hover:bg-slate-800 hover:border-indigo-500/30 transition-all duration-200">
                                <div class="flex items-center gap-4 flex-1 min-w-0">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-indigo-600/20 text-indigo-400 flex-shrink-0">
                                        @switch($lesson->type)
                                            @case('video')
                                                <i class="fa-solid fa-play"></i>
                                                @break
                                            @case('code_task')
                                                <i class="fa-solid fa-code"></i>
                                                @break
                                            @case('quiz')
                                                <i class="fa-solid fa-question-circle"></i>
                                                @break
                                            @case('field_task')
                                                <i class="fa-solid fa-upload"></i>
                                                @break
                                            @case('assignment')
                                                <i class="fa-solid fa-file-lines"></i>
                                                @break
                                            @default
                                                <i class="fa-solid fa-book"></i>
                                        @endswitch
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="font-medium text-white truncate">{{ $lesson->title }}</h3>
                                        <div class="flex items-center gap-3 text-xs text-slate-400 mt-1">
                                            <span class="flex items-center gap-1">
                                                <i class="fa-solid fa-clock"></i> {{ $lesson->estimated_minutes }} мин
                                            </span>
                                            <span class="badge badge-secondary px-2 py-0.5 rounded-full text-xs capitalize">{{ $lesson->type }}</span>
                                            @if ($lesson->is_free)
                                                <span class="badge badge-free px-2 py-0.5 rounded-full text-xs">Бесплатно</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    @can('view', [$lesson])
                                        <a href="{{ route('lessons.show', $lesson) }}" class="btn btn-primary btn-sm px-4 py-2">
                                            <i class="fa-solid fa-arrow-right mr-1"></i> Открыть
                                        </a>
                                    @else
                                        <button class="btn btn-secondary btn-sm px-4 py-2 opacity-50 cursor-not-allowed" disabled>
                                            <i class="fa-solid fa-lock mr-1"></i> Закрыто
                                        </button>
                                    @endcan
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection