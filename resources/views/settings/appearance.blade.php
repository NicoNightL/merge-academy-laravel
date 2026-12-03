@extends('layouts.app')

@section('title', 'Внешний вид — Настройки — MergeAcademy')

@section('content')
<div class="settings-page">
    <div class="settings-container">
        <!-- Header -->
        <header class="settings-header">
            <h1 class="settings-title">Настройки</h1>
            <p class="settings-description">Управляйте своим профилем, уведомлениями, безопасностью и внешним видом</p>
        </header>

        <!-- Tab Navigation (Switcher style like welcome page) -->
        <nav class="settings-tabs" role="tablist" aria-label="Разделы настроек">
            <a href="{{ route('settings.profile') }}" role="tab" id="tab-profile" class="settings-tab" aria-selected="false" aria-controls="panel-profile">
                <x-bi-person class="settings-tab-icon" /> Профиль
            </a>
            <a href="{{ route('settings.account') }}" role="tab" id="tab-account" class="settings-tab" aria-selected="false" aria-controls="panel-account">
                <x-bi-gear class="settings-tab-icon" /> Аккаунт
            </a>
            <a href="{{ route('settings.notifications') }}" role="tab" id="tab-notifications" class="settings-tab" aria-selected="false" aria-controls="panel-notifications">
                <x-bi-bell class="settings-tab-icon" /> Уведомления
            </a>
            <a href="{{ route('settings.appearance') }}" role="tab" id="tab-appearance" class="settings-tab settings-tab--active" aria-selected="true" aria-controls="panel-appearance">
                <x-bi-palette class="settings-tab-icon" /> Внешний вид
            </a>
            <a href="{{ route('settings.security') }}" role="tab" id="tab-security" class="settings-tab" aria-selected="false" aria-controls="panel-security">
                <x-bi-shield-lock class="settings-tab-icon" /> Безопасность
            </a>
        </nav>

        <!-- Tab Panel -->
        <div class="settings-panels">
<div role="tabpanel" id="panel-appearance" class="settings-panel" aria-labelledby="tab-appearance" hidden>
    <div class="settings-card">
        <header class="settings-card-header">
            <h2 class="settings-card-title">Внешний вид</h2>
            <p class="settings-card-description">Настройте тему, плотность интерфейса и анимации</p>
        </header>

        <form action="{{ route('settings.appearance.update') }}" method="POST" class="settings-form">
            @method('PUT')
            @csrf

            <div class="settings-section">
                <h3 class="settings-section-title">Тема</h3>
                
                <div class="settings-theme-options">
                    <label class="settings-theme-option {{ (old('theme', auth()->user()->preferences?->theme ?? 'system') === 'light') ? 'settings-theme-option--active' : '' }}">
                        <input type="radio" name="theme" value="light" {{ (old('theme', auth()->user()->preferences?->theme ?? 'system') === 'light') ? 'checked' : '' }} class="settings-theme-input">
                        <div class="settings-theme-preview settings-theme-preview--light"></div>
                        <span class="settings-theme-label">Светлая</span>
                    </label>

                    <label class="settings-theme-option {{ (old('theme', auth()->user()->preferences?->theme ?? 'system') === 'dark') ? 'settings-theme-option--active' : '' }}">
                        <input type="radio" name="theme" value="dark" {{ (old('theme', auth()->user()->preferences?->theme ?? 'system') === 'dark') ? 'checked' : '' }} class="settings-theme-input">
                        <div class="settings-theme-preview settings-theme-preview--dark"></div>
                        <span class="settings-theme-label">Тёмная</span>
                    </label>

                    <label class="settings-theme-option {{ (old('theme', auth()->user()->preferences?->theme ?? 'system') === 'system') ? 'settings-theme-option--active' : '' }}">
                        <input type="radio" name="theme" value="system" {{ (old('theme', auth()->user()->preferences?->theme ?? 'system') === 'system') ? 'checked' : '' }} class="settings-theme-input">
                        <div class="settings-theme-preview settings-theme-preview--system"></div>
                        <span class="settings-theme-label">Системная</span>
                    </label>
                </div>
            </div>

            <div class="settings-section">
                <h3 class="settings-section-title">Плотность интерфейса</h3>
                
                <div class="settings-toggle">
                    <input type="checkbox" name="compact_mode" value="1" {{ old('compact_mode', auth()->user()->preferences?->compact_mode ?? false) ? 'checked' : '' }} class="settings-toggle-input" id="compact_mode">
                    <span class="settings-toggle-slider"></span>
                    <div class="settings-toggle-label">
                        <strong>Компактный режим</strong>
                        <span>Уменьшает отступы и размеры элементов</span>
                    </div>
                </div>
            </div>

            <div class="settings-section">
                <h3 class="settings-section-title">Анимации</h3>
                
                <div class="settings-toggle">
                    <input type="checkbox" name="animations" value="1" {{ old('animations', auth()->user()->preferences?->animations ?? true) ? 'checked' : '' }} class="settings-toggle-input" id="animations">
                    <span class="settings-toggle-slider"></span>
                    <div class="settings-toggle-label">
                        <strong>Включить анимации</strong>
                        <span>Плавные переходы и эффекты</span>
                    </div>
                </div>
            </div>

            <div class="settings-form-actions">
                <button type="submit" class="btn-accent btn-accent--indigo btn-accent--solid">
                    <x-bi-check class="btn-icon" /> Сохранить
                </button>
            </div>
        </form>
    </div>
</div>

        </div>
    </div>
</div>
@endsection

@push('styles')
@vite(['resources/css/pages/_settings.css'])
@endpush

@push('scripts')
@vite(['resources/js/settings.js'])
@endpush
