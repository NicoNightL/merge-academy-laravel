@extends('layouts.app')

@section('title', 'Профиль — Настройки — MergeAcademy')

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
            <a href="{{ route('settings.profile') }}" role="tab" id="tab-profile" class="settings-tab settings-tab--active" aria-selected="true" aria-controls="panel-profile">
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
            <a href="{{ route('settings.security') }}" role="tab" id="tab-security" class="settings-tab" aria-selected="false" aria-controls="panel-security">
                <x-bi-shield-lock class="settings-tab-icon" /> Безопасность
            </a>
        </nav>

        <!-- Tab Panel -->
        <div class="settings-panels">
            @include('settings.partials.profile')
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
