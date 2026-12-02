@extends('layouts.app')

@section('title', 'Курсы — MergeAcademy')

@section('content')
<div class="main">
    <div class="grid-container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header -->
        <div class="col-span-12 mb-12">
            <h1 class="text-4xl font-bold mb-4">Каталог курсов</h1>
            <p class="text-lg text-slate-300">Выбери направление, которое тебе интересно, и начни создавать уже сегодня</p>
        </div>
        
        <!-- Courses Grid -->
        <div class="col-span-12">
            @if ($courses->isEmpty())
                <div class="col-span-12 text-center py-20">
                    <div class="bg-gradient-to-br from-indigo-600/20 to-purple-600/20 border border-indigo-500/30 rounded-2xl p-12">
                        <i class="fa-solid fa-book-open text-6xl text-indigo-400/50 mb-4"></i>
                        <h3 class="text-2xl font-bold mb-2">Курсов пока нет</h3>
                        <p class="text-slate-400">Мы работаем над созданием первых курсов. Загляни позже!</p>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($courses as $course)
                        <article class="card-hover bg-slate-900/50 backdrop-blur-lg border border-slate-700/50 rounded-2xl overflow-hidden group">
                            <div class="relative aspect-video overflow-hidden">
                                @if ($course->cover_image)
                                    <img src="{{ asset('storage/' . $course->cover_image) }}" alt="{{ $course->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-indigo-600/30 to-purple-600/30 flex items-center justify-center">
                                        <i class="fa-solid fa-code text-6xl text-indigo-400/50"></i>
                                    </div>
                                @endif
                                
                                <div class="absolute top-4 right-4 flex gap-2">
                                    <span class="badge badge-{{ $course->is_free ? 'free' : 'paid' }} px-3 py-1 rounded-full text-xs font-medium">
                                        {{ $course->is_free ? 'Бесплатно' : number_format($course->price_minor / 100, 0, ',', ' ') . ' ₽' }}
                                    </span>
                                </div>
                                
                                @if (auth()->check() && auth()->user()->hasRole('admin'))
                                    <div class="absolute top-4 left-4 admin-course-controls flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('courses.edit', $course) }}" class="btn-edit w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center hover:bg-amber-600 transition-colors" title="Редактировать">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="btn-delete w-10 h-10 rounded-full bg-red-500 text-white flex items-center justify-center hover:bg-red-600 transition-colors" title="Удалить">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full h-full flex items-center justify-center">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="p-6">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="badge badge-primary px-3 py-1 rounded-full text-xs font-medium">{{ $course->section->title }}</span>
                                    <span class="badge badge-secondary px-3 py-1 rounded-full text-xs font-medium capitalize">{{ $course->level }}</span>
                                </div>
                                
                                <h2 class="text-xl font-bold mb-2 group-hover:text-indigo-400 transition-colors">{{ $course->title }}</h2>
                                <p class="text-slate-400 mb-4 line-clamp-2">{{ $course->short_description ?? $course->description }}</p>
                                
                                <div class="flex items-center justify-between pt-4 border-t border-slate-700/50">
                                    <div class="flex items-center gap-2 text-sm text-slate-400">
                                        <i class="fa-solid fa-clock text-indigo-400"></i>
                                        <span>{{ $course->estimated_hours }} ч</span>
                                        <i class="fa-solid fa-signal text-indigo-400 mx-2"></i>
                                        <span class="capitalize">{{ $course->level }}</span>
                                    </div>
                                    
                                    <a href="{{ route('courses.detail', $course) }}" class="btn btn-primary btn-sm">
                                        <i class="fa-solid fa-arrow-right mr-1"></i> Подробнее
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                
            @endif
        </div>
    </div>
</div>
@endsection