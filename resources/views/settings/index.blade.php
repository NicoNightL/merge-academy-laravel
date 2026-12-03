@extends('layouts.app')

@section('title', 'Настройки — MergeAcademy')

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
            <button role="tab" id="tab-profile" class="settings-tab settings-tab--active" aria-selected="true" aria-controls="panel-profile" data-target="profile">
                <x-bi-person class="settings-tab-icon" /> Профиль
            </button>
            <button role="tab" id="tab-account" class="settings-tab" aria-selected="false" aria-controls="panel-account" data-target="account">
                <x-bi-gear class="settings-tab-icon" /> Аккаунт
            </button>
            <button role="tab" id="tab-notifications" class="settings-tab" aria-selected="false" aria-controls="panel-notifications" data-target="notifications">
                <x-bi-bell class="settings-tab-icon" /> Уведомления
            </button>
            <button role="tab" id="tab-appearance" class="settings-tab" aria-selected="false" aria-controls="panel-appearance" data-target="appearance">
                <x-bi-palette class="settings-tab-icon" /> Внешний вид
            </button>
            <button role="tab" id="tab-security" class="settings-tab" aria-selected="false" aria-controls="panel-security" data-target="security">
                <x-bi-shield-lock class="settings-tab-icon" /> Безопасность
            </button>
        </nav>

        <!-- Tab Panels -->
        <div class="settings-panels">
            @include('settings.partials.profile')
            @include('settings.partials.account')
            @include('settings.partials.notifications')
            @include('settings.partials.appearance')
            @include('settings.partials.security')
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
