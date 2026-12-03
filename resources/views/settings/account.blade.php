@extends('layouts.app')

@section('title', 'Аккаунт — Настройки — MergeAcademy')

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
            <a href="{{ route('settings.account') }}" role="tab" id="tab-account" class="settings-tab settings-tab--active" aria-selected="true" aria-controls="panel-account">
                <x-bi-gear class="settings-tab-icon" /> Аккаунт
            </a>
            <a href="{{ route('settings.notifications') }}" role="tab" id="tab-notifications" class="settings-tab" aria-selected="false" aria-controls="panel-notifications">
                <x-bi-bell class="settings-tab-icon" /> Уведомления
            </a>
            <a href="{{ route('settings.appearance') }}" role="tab" id="tab-appearance" class="settings-tab" aria-selected="false" aria-controls="panel-appearance">
                <x-bi-palette class="settings-tab-icon" /> Внешний вид
            </a>
            <a href="{{ route('settings.security') }}" role="tab" id="tab-security" class="settings-tab" aria-selected="false" aria-controls="panel-security">
                <x-bi-shield-lock class="settings-tab-icon" /> Безопасность
            </a>
        </nav>

        <!-- Tab Panel -->
        <div class="settings-panels">
<div role="tabpanel" id="panel-account" class="settings-panel" aria-labelledby="tab-account" hidden>
    <div class="settings-card">
        <header class="settings-card-header">
            <h2 class="settings-card-title">Аккаунт</h2>
            <p class="settings-card-description">Настройки имени пользователя, языка и часового пояса</p>
        </header>

        <form action="{{ route('settings.account.update') }}" method="POST" class="settings-form">
            @method('PUT')
            @csrf

            <div class="settings-field">
                <label for="username" class="settings-label">Имя пользователя</label>
                <div class="settings-input-with-prefix">
                    <span class="settings-input-prefix">@</span>
                    <input type="text" id="username" name="username" value="{{ old('username', auth()->user()->username ?? '') }}" class="settings-input" placeholder="username" autocomplete="username" maxlength="50">
                </div>
                <p class="settings-hint">Только латиница, цифры и подчёркивание. Используется в профиле и упоминаниях.</p>
                @error('username')
                    <p class="settings-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="settings-form-row">
                <div class="settings-field">
                    <label for="language" class="settings-label">Язык интерфейса</label>
                    <select id="language" name="language" class="settings-select">
                        <option value="ru" {{ (old('language', auth()->user()->preferences?->language ?? 'ru') === 'ru') ? 'selected' : '' }}>Русский</option>
                        <option value="en" {{ (old('language', auth()->user()->preferences?->language ?? 'ru') === 'en') ? 'selected' : '' }}>English</option>
                    </select>
                </div>

                <div class="settings-field">
                    <label for="timezone" class="settings-label">Часовой пояс</label>
                    <select id="timezone" name="timezone" class="settings-select">
                        <option value="Europe/Moscow" {{ (old('timezone', auth()->user()->preferences?->timezone ?? 'Europe/Moscow') === 'Europe/Moscow') ? 'selected' : '' }}>Москва (UTC+3)</option>
                        <option value="Europe/Kaliningrad" {{ (old('timezone', auth()->user()->preferences?->timezone) === 'Europe/Kaliningrad') ? 'selected' : '' }}>Калининград (UTC+2)</option>
                        <option value="Europe/Samara" {{ (old('timezone', auth()->user()->preferences?->timezone) === 'Europe/Samara') ? 'selected' : '' }}>Самара (UTC+4)</option>
                        <option value="Asia/Yekaterinburg" {{ (old('timezone', auth()->user()->preferences?->timezone) === 'Asia/Yekaterinburg') ? 'selected' : '' }}>Екатеринбург (UTC+5)</option>
                        <option value="Asia/Omsk" {{ (old('timezone', auth()->user()->preferences?->timezone) === 'Asia/Omsk') ? 'selected' : '' }}>Омск (UTC+6)</option>
                        <option value="Asia/Krasnoyarsk" {{ (old('timezone', auth()->user()->preferences?->timezone) === 'Asia/Krasnoyarsk') ? 'selected' : '' }}>Красноярск (UTC+7)</option>
                        <option value="Asia/Irkutsk" {{ (old('timezone', auth()->user()->preferences?->timezone) === 'Asia/Irkutsk') ? 'selected' : '' }}>Иркутск (UTC+8)</option>
                        <option value="Asia/Yakutsk" {{ (old('timezone', auth()->user()->preferences?->timezone) === 'Asia/Yakutsk') ? 'selected' : '' }}>Якутск (UTC+9)</option>
                        <option value="Asia/Vladivostok" {{ (old('timezone', auth()->user()->preferences?->timezone) === 'Asia/Vladivostok') ? 'selected' : '' }}>Владивосток (UTC+10)</option>
                        <option value="Asia/Magadan" {{ (old('timezone', auth()->user()->preferences?->timezone) === 'Asia/Magadan') ? 'selected' : '' }}>Магадан (UTC+11)</option>
                        <option value="Asia/Kamchatka" {{ (old('timezone', auth()->user()->preferences?->timezone) === 'Asia/Kamchatka') ? 'selected' : '' }}>Камчатка (UTC+12)</option>
                    </select>
                </div>
            </div>

            <div class="settings-form-actions">
                <button type="submit" class="btn-accent btn-accent--indigo btn-accent--solid">
                    <x-bi-check class="btn-icon" /> Сохранить
                </button>
            </div>
        </form>

        <!-- Danger Zone -->
        <div class="settings-card settings-card--danger">
            <header class="settings-card-header">
                <h2 class="settings-card-title">Удаление аккаунта</h2>
                <p class="settings-card-description">Это действие необратимо. Все ваши данные будут удалены навсегда.</p>
            </header>

            <form action="{{ route('settings.account.delete') }}" method="POST" class="settings-form" onsubmit="return confirm('Вы уверены, что хотите безвозвратно удалить свой аккаунт?');">
                @method('DELETE')
                @csrf

                <div class="settings-field">
                    <label for="password_confirmation" class="settings-label">Подтвердите пароль <span class="settings-required" aria-hidden="true">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="settings-input" required autocomplete="current-password">
                    @error('password_confirmation')
                        <p class="settings-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="settings-field">
                    <div class="settings-checkbox">
                        <input type="checkbox" id="confirm_delete" name="confirm_delete" value="1" required class="settings-checkbox-input">
                        <label for="confirm_delete" class="settings-checkbox-label">Я понимаю, что все мои данные будут безвозвратно удалены</label>
                    </div>
                    @error('confirm_delete')
                        <p class="settings-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="settings-danger-actions">
                    <button type="submit" class="btn-accent btn-accent--red btn-accent--solid">
                        <x-bi-trash class="btn-icon" /> Удалить аккаунт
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
