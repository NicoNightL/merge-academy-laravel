@extends('layouts.app')

@section('title', 'Безопасность — Настройки — MergeAcademy')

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
            <a href="{{ route('settings.appearance') }}" role="tab" id="tab-appearance" class="settings-tab" aria-selected="false" aria-controls="panel-appearance">
                <x-bi-palette class="settings-tab-icon" /> Внешний вид
            </a>
            <a href="{{ route('settings.security') }}" role="tab" id="tab-security" class="settings-tab settings-tab--active" aria-selected="true" aria-controls="panel-security">
                <x-bi-shield-lock class="settings-tab-icon" /> Безопасность
            </a>
        </nav>

        <!-- Tab Panel -->
        <div class="settings-panels">
<div role="tabpanel" id="panel-security" class="settings-panel" aria-labelledby="tab-security" hidden>
    <div class="settings-card">
        <header class="settings-card-header">
            <h2 class="settings-card-title">Безопасность</h2>
            <p class="settings-card-description">Управляйте паролем, двухфакторной аутентификацией и сессиями</p>
        </header>

        <form action="{{ route('settings.security.update') }}" method="POST" class="settings-form">
            @method('PUT')
            @csrf

            <div class="settings-section">
                <h3 class="settings-section-title">Смена пароля</h3>
                
                <div class="settings-field">
                    <label for="current_password" class="settings-label">Текущий пароль <span class="settings-required" aria-hidden="true">*</span></label>
                    <input type="password" id="current_password" name="current_password" class="settings-input" autocomplete="current-password" placeholder="Введите текущий пароль">
                    @error('current_password')
                        <p class="settings-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="settings-field">
                    <label for="password" class="settings-label">Новый пароль <span class="settings-required" aria-hidden="true">*</span></label>
                    <input type="password" id="password" name="password" class="settings-input" autocomplete="new-password" placeholder="Минимум 8 символов, заглавная, строчная, цифра, спецсимвол">
                    @error('password')
                        <p class="settings-error">{{ $message }}</p>
                    @enderror
                    <p class="settings-hint">Минимум 8 символов: заглавная, строчная, цифра, спецсимвол</p>
                </div>

                <div class="settings-field">
                    <label for="password_confirmation" class="settings-label">Подтверждение нового пароля <span class="settings-required" aria-hidden="true">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="settings-input" autocomplete="new-password" placeholder="Повторите новый пароль">
                    @error('password_confirmation')
                        <p class="settings-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="settings-section">
                <h3 class="settings-section-title">Двухфакторная аутентификация (2FA)</h3>
                
                <div class="settings-toggle">
                    <input type="checkbox" name="two_factor_enabled" value="1" {{ old('two_factor_enabled', auth()->user()->preferences?->two_factor_enabled ?? false) ? 'checked' : '' }} class="settings-toggle-input" id="two_factor_enabled">
                    <span class="settings-toggle-slider"></span>
                    <div class="settings-toggle-label">
                        <strong>Включить 2FA</strong>
                        <span>Дополнительный уровень безопасности при входе</span>
                    </div>
                </div>
                
                <div class="settings-2fa-info" style="display: {{ old('two_factor_enabled', auth()->user()->preferences?->two_factor_enabled ?? false) ? 'block' : 'none' }};">
                    <p class="settings-hint">После включения вам будет предложено настроить приложение-аутентификатор (Google Authenticator, Authy и т.д.)</p>
                </div>
            </div>

            <div class="settings-section">
                <h3 class="settings-section-title">Активные сессии</h3>
                
                <p class="settings-hint">Здесь будет отображаться список активных сессий с возможностью отзыва</p>
                
                <div class="settings-form-actions">
                    <button type="button" class="btn-accent btn-accent--outline" onclick="alert('Функция отзыва сессий будет реализована позже')">
                        <x-bi-box-arrow-right class="btn-icon" /> Выйти из всех сессий
                    </button>
                </div>
            </div>

            <div class="settings-form-actions">
                <button type="submit" class="btn-accent btn-accent--indigo btn-accent--solid">
                    <x-bi-check class="btn-icon" /> Сохранить изменения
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
