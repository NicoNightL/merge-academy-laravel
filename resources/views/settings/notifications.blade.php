@extends('layouts.app')

@section('title', 'Уведомления — Настройки — MergeAcademy')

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
            <a href="{{ route('settings.notifications') }}" role="tab" id="tab-notifications" class="settings-tab settings-tab--active" aria-selected="true" aria-controls="panel-notifications">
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
<div role="tabpanel" id="panel-notifications" class="settings-panel" aria-labelledby="tab-notifications" hidden>
    <div class="settings-card">
        <header class="settings-card-header">
            <h2 class="settings-card-title">Уведомления</h2>
            <p class="settings-card-description">Настройте, какие уведомления вы хотите получать и как</p>
        </header>

        <form action="{{ route('settings.notifications.update') }}" method="POST" class="settings-form">
            @method('PUT')
            @csrf

            <div class="settings-section">
                <h3 class="settings-section-title">Email-уведомления</h3>
                
                <div class="settings-toggle-grid">
                    <label class="settings-toggle">
                        <input type="checkbox" name="email_newsletter" value="1" {{ old('email_newsletter', auth()->user()->preferences?->notification_preferences?->email_newsletter ?? true) ? 'checked' : '' }} class="settings-toggle-input">
                        <span class="settings-toggle-slider"></span>
                        <div class="settings-toggle-label">
                            <strong>Новостная рассылка</strong>
                            <span>Новости платформы, обновления и советы</span>
                        </div>
                    </label>

                    <label class="settings-toggle">
                        <input type="checkbox" name="email_course_updates" value="1" {{ old('email_course_updates', auth()->user()->preferences?->notification_preferences?->email_course_updates ?? true) ? 'checked' : '' }} class="settings-toggle-input">
                        <span class="settings-toggle-slider"></span>
                        <div class="settings-toggle-label">
                            <strong>Обновления курсов</strong>
                            <span>Новые уроки, изменения в программе</span>
                        </div>
                    </label>

                    <label class="settings-toggle">
                        <input type="checkbox" name="email_achievements" value="1" {{ old('email_achievements', auth()->user()->preferences?->notification_preferences?->email_achievements ?? true) ? 'checked' : '' }} class="settings-toggle-input">
                        <span class="settings-toggle-slider"></span>
                        <div class="settings-toggle-label">
                            <strong>Достижения</strong>
                            <span>Поздравления с получением наград</span>
                        </div>
                    </label>

                    <label class="settings-toggle">
                        <input type="checkbox" name="email_mentions" value="1" {{ old('email_mentions', auth()->user()->preferences?->notification_preferences?->email_mentions ?? true) ? 'checked' : '' }} class="settings-toggle-input">
                        <span class="settings-toggle-slider"></span>
                        <div class="settings-toggle-label">
                            <strong>Упоминания</strong>
                            <span>Когда вас упоминают в комментариях</span>
                        </div>
                    </label>

                    <label class="settings-toggle">
                        <input type="checkbox" name="email_comments" value="1" {{ old('email_comments', auth()->user()->preferences?->notification_preferences?->email_comments ?? true) ? 'checked' : '' }} class="settings-toggle-input">
                        <span class="settings-toggle-slider"></span>
                        <div class="settings-toggle-label">
                            <strong>Комментарии</strong>
                            <span>Ответы на ваши комментарии</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="settings-section">
                <h3 class="settings-section-title">Push-уведомления (браузер)</h3>
                
                <div class="settings-toggle-grid">
                    <label class="settings-toggle">
                        <input type="checkbox" name="push_newsletter" value="1" {{ old('push_newsletter', auth()->user()->preferences?->notification_preferences?->push_newsletter ?? false) ? 'checked' : '' }} class="settings-toggle-input">
                        <span class="settings-toggle-slider"></span>
                        <div class="settings-toggle-label">
                            <strong>Новостная рассылка</strong>
                        </div>
                    </label>

                    <label class="settings-toggle">
                        <input type="checkbox" name="push_course_updates" value="1" {{ old('push_course_updates', auth()->user()->preferences?->notification_preferences?->push_course_updates ?? true) ? 'checked' : '' }} class="settings-toggle-input">
                        <span class="settings-toggle-slider"></span>
                        <div class="settings-toggle-label">
                            <strong>Обновления курсов</strong>
                        </div>
                    </label>

                    <label class="settings-toggle">
                        <input type="checkbox" name="push_achievements" value="1" {{ old('push_achievements', auth()->user()->preferences?->notification_preferences?->push_achievements ?? true) ? 'checked' : '' }} class="settings-toggle-input">
                        <span class="settings-toggle-slider"></span>
                        <div class="settings-toggle-label">
                            <strong>Достижения</strong>
                        </div>
                    </label>

                    <label class="settings-toggle">
                        <input type="checkbox" name="push_mentions" value="1" {{ old('push_mentions', auth()->user()->preferences?->notification_preferences?->push_mentions ?? true) ? 'checked' : '' }} class="settings-toggle-input">
                        <span class="settings-toggle-slider"></span>
                        <div class="settings-toggle-label">
                            <strong>Упоминания</strong>
                        </div>
                    </label>

                    <label class="settings-toggle">
                        <input type="checkbox" name="push_comments" value="1" {{ old('push_comments', auth()->user()->preferences?->notification_preferences?->push_comments ?? true) ? 'checked' : '' }} class="settings-toggle-input">
                        <span class="settings-toggle-slider"></span>
                        <div class="settings-toggle-label">
                            <strong>Комментарии</strong>
                        </div>
                    </label>
                </div>
            </div>

            <div class="settings-section">
                <h3 class="settings-section-title">Дайджест</h3>
                
                <div class="settings-field">
                    <label for="digest_frequency" class="settings-label">Частота сводки</label>
                    <select id="digest_frequency" name="digest_frequency" class="settings-select">
                        <option value="daily" {{ (old('digest_frequency', auth()->user()->preferences?->notification_preferences?->digest_frequency ?? 'weekly') === 'daily') ? 'selected' : '' }}>Ежедневно</option>
                        <option value="weekly" {{ (old('digest_frequency', auth()->user()->preferences?->notification_preferences?->digest_frequency ?? 'weekly') === 'weekly') ? 'selected' : '' }}>Еженедельно (понедельник)</option>
                        <option value="never" {{ (old('digest_frequency', auth()->user()->preferences?->notification_preferences?->digest_frequency ?? 'weekly') === 'never') ? 'selected' : '' }}>Не присылать</option>
                    </select>
                    <p class="settings-hint">Сводка активности за период приходит на email</p>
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
