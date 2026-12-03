@extends('layouts.app')

@section('title', 'Dashboard — MergeAcademy')

@section('content')
<div class="dashboard">
    <!-- Role Switcher -->
    <div class="dashboard-switcher" id="dashboardSwitcher">
        <div class="dashboard-switcher-tabs" role="tablist" aria-label="Выбор роли">
            @php
                $user = auth()->user();
                $roles = $user ? $user->getRoleNames()->toArray() : [];
                $isAdmin = in_array('super-admin', $roles) || in_array('admin', $roles);
                // Map DB roles to dashboard panels
                $hasCreator = in_array('creator', $roles);
                $hasCurator = in_array('instructor', $roles);  // instructor = куратор
                $hasModerator = in_array('moderator', $roles);
                $isStudent = in_array('student', $roles);
                // Always show learner and creator, conditional others
                $availableRoles = ['learner', 'creator'];
                if ($hasCurator || $isAdmin) $availableRoles[] = 'curator';
                if ($hasModerator || $isAdmin) $availableRoles[] = 'moderator';
                if ($isAdmin) $availableRoles[] = 'admin';
            @endphp

            <button role="tab" class="dashboard-switcher-tab {{ $activeRole === 'student' ? 'dashboard-switcher-tab--active' : '' }}" data-role="student" aria-selected="{{ $activeRole === 'learner' }}">
                <x-bi-journal-bookmark class="dashboard-switcher-tab-icon" /> Обучающийся
            </button>

            <button role="tab" class="dashboard-switcher-tab {{ $activeRole === 'creator' ? 'dashboard-switcher-tab--active' : '' }}" data-role="creator" aria-selected="{{ $activeRole === 'creator' }}">
                <x-bi-journal-plus class="dashboard-switcher-tab-icon" /> Создатель курсов
            </button>

            @if ($hasCurator || $isAdmin)
                <button role="tab" class="dashboard-switcher-tab {{ $activeRole === 'curator' ? 'dashboard-switcher-tab--active' : '' }}" data-role="instructor" aria-selected="{{ $activeRole === 'curator' }}">
                    <x-bi-people class="dashboard-switcher-tab-icon" /> Куратор
                </button>
            @endif

            @if ($hasModerator || $isAdmin)
                <button role="tab" class="dashboard-switcher-tab {{ $activeRole === 'moderator' ? 'dashboard-switcher-tab--active' : '' }}" data-role="moderator" aria-selected="{{ $activeRole === 'moderator' }}">
                    <x-bi-shield class="dashboard-switcher-tab-icon" /> Модератор
                </button>
            @endif

            @if ($isAdmin)
                <button role="tab" class="dashboard-switcher-tab {{ $activeRole === 'admin' ? 'dashboard-switcher-tab--active' : '' }}" data-role="admin" aria-selected="{{ $activeRole === 'admin' }}">
                    <x-bi-tools class="dashboard-switcher-tab-icon" /> Администратор
                </button>
            @endif
        </div>
    </div>

    <!-- Learner Panel -->
    <div id="panel-student" class="dashboard-panel {{ $activeRole === 'learner' ? 'dashboard-panel--active' : '' }}" role="tabpanel" aria-labelledby="tab-student">
        @include('dashboard.panels.student', ['tracks' => $enrolledTracks, 'stats' => $stats])
    </div>

    <!-- Creator Panel -->
    <div id="panel-creator" class="dashboard-panel {{ $activeRole === 'creator' ? 'dashboard-panel--active' : '' }}" role="tabpanel" aria-labelledby="tab-creator">
        @include('dashboard.panels.creator', ['tracks' => $createdTracks, 'stats' => $stats])
    </div>

    <!-- Curator Panel -->
    @if ($hasCurator || $isAdmin)
        <div id="panel-instructor" class="dashboard-panel {{ $activeRole === 'curator' ? 'dashboard-panel--active' : '' }}" role="tabpanel" aria-labelledby="tab-instructor">
            @include('dashboard.panels.instructor', ['tracks' => $createdTracks, 'stats' => $stats])
        </div>
    @endif

    <!-- Moderator Panel -->
    @if ($hasModerator || $isAdmin)
        <div id="panel-moderator" class="dashboard-panel {{ $activeRole === 'moderator' ? 'dashboard-panel--active' : '' }}" role="tabpanel" aria-labelledby="tab-moderator">
            @include('dashboard.panels.moderator', ['tracks' => $enrolledTracks, 'stats' => $stats])
        </div>
    @endif

    <!-- Admin Panel -->
    @if ($isAdmin)
        <div id="panel-admin" class="dashboard-panel {{ $activeRole === 'admin' ? 'dashboard-panel--active' : '' }}" role="tabpanel" aria-labelledby="tab-admin">
            @include('dashboard.panels.admin', ['tracks' => $enrolledTracks, 'stats' => $stats])
        </div>
    @endif
    </div>
</div>
@endsection

@push('scripts')
@vite(['resources/js/dashboard.js'])
@endpush
