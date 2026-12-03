@extends('layouts.auth')

@section('title', 'Вход / Регистрация — MergeAcademy')

@section('content')
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-wrapper">
            <!-- Logo Section - always on top -->
            <header class="auth-header">
                <div class="auth-header-bg">
                    <a href="{{ route('home') }}" class="brand-link" aria-label="MergeAcademy - Главная">
                        <x-brand-icon variant="full" width="280" height="38" class="auth-header-logo" />
                    </a>
                </div>
            </header>

            <!-- Auth Card -->
            <article class="auth-card">
                <!-- Switcher Tabs -->
                <div class="auth-switcher" role="tablist" aria-label="Форма авторизации">
                    <button role="tab" id="tab-login" class="auth-switcher-btn auth-switcher-btn--active" aria-selected="true" aria-controls="panel-login" data-target="login">
                        <x-bi-box-arrow-in-right class="auth-switcher-icon" /> Вход
                    </button>
                    <button role="tab" id="tab-register" class="auth-switcher-btn" aria-selected="false" aria-controls="panel-register" data-target="register">
                        <x-bi-person-plus class="auth-switcher-icon" /> Регистрация
                    </button>
                </div>

                <!-- Login Panel (default) -->
                <div role="tabpanel" id="panel-login" class="auth-panel auth-panel--active" aria-labelledby="tab-login">
                    <header class="auth-panel-header">
                        <h2 class="auth-panel-title">Добро пожаловать обратно</h2>
                        <p class="auth-panel-subtitle">Войдите в свой аккаунт MergeAcademy</p>
                    </header>

                    <form class="auth-form" method="POST" action="{{ route('login.post') }}">
                        @csrf

                        <!-- Validation Errors -->
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <x-bi-exclamation-triangle class="alert-icon" />
                                <div class="alert-content">
                                    <p class="alert-title">Ошибки валидации</p>
                                    <ul class="alert-message list-disc list-inside space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{$error}}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-input @error('email') form-input-error @enderror"
                                   placeholder="example@mail.com" required autocomplete="email"
                                   value="{{ old('email') }}" aria-describedby="email-error">
                            @error('email')
                                <p class="error-message" id="email-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" id="password" name="password" class="form-input @error('password') form-input-error @enderror"
                                   placeholder="Введите пароль" required autocomplete="current-password"
                                   aria-describedby="password-error">
                            @error('password')
                                <p class="error-message" id="password-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="checkbox-wrapper">
                                <input type="checkbox" id="remember" name="remember" class="form-checkbox">
                                <label for="remember" class="checkbox-label">Запомнить меня</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="forgot-link">Забыли пароль?</a>
                            @endif
                        </div>

                        <button type="submit" class="btn-accent btn-accent--indigo btn-accent--solid btn-submit">
                            <x-bi-box-arrow-in-right class="btn-icon" /> Войти
                        </button>
                    </form>
                </div>

                <!-- Register Panel -->
                <div role="tabpanel" id="panel-register" class="auth-panel" aria-labelledby="tab-register" hidden>
                    <header class="auth-panel-header">
                        <h2 class="auth-panel-title">Создать аккаунт</h2>
                        <p class="auth-panel-subtitle">Присоединяйтесь к MergeAcademy</p>
                    </header>

                    <form class="auth-form" method="POST" action="{{ route('register.post') }}">
                        @csrf

                        <!-- Validation Errors -->
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <x-bi-exclamation-triangle class="alert-icon" />
                                <div class="alert-content">
                                    <p class="alert-title">Ошибки валидации</p>
                                    <ul class="alert-message list-disc list-inside space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{$error}}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="name" class="form-label">Имя</label>
                            <input type="text" id="name" name="name" class="form-input @error('name') form-input-error @enderror"
                                   placeholder="Ваше имя" required autocomplete="name"
                                   value="{{ old('name') }}" aria-describedby="name-error">
                            @error('name')
                                <p class="error-message" id="name-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-input @error('email') form-input-error @enderror"
                                   placeholder="example@mail.com" required autocomplete="email"
                                   value="{{ old('email') }}" aria-describedby="email-error">
                            @error('email')
                                <p class="error-message" id="email-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" id="password" name="password" class="form-input @error('password') form-input-error @enderror"
                                   placeholder="Минимум 8 символов" required autocomplete="new-password"
                                   aria-describedby="password-error">
                            @error('password')
                                <p class="error-message" id="password-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input @error('password_confirmation') form-input-error @enderror"
                                   placeholder="Повторите пароль" required autocomplete="new-password"
                                   aria-describedby="password_confirmation-error">
                            @error('password_confirmation')
                                <p class="error-message" id="password_confirmation-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="checkbox-wrapper">
                                <input type="checkbox" id="terms" name="terms" class="form-checkbox" required>
                                <label for="terms" class="checkbox-label">Согласен с <a href="#" class="terms-link">условиями использования</a> и <a href="#" class="terms-link">политикой конфиденциальности</a></label>
                            </div>
                        </div>

                        <button type="submit" class="btn-accent btn-accent--indigo btn-accent--solid btn-submit">
                            <x-bi-box-arrow-in-right class="btn-icon" /> Зарегистрироваться
                        </button>
                    </form>
                </div>

                <!-- Divider -->
                <div class="auth-divider">
                    <span>или</span>
                </div>

                <!-- Social Login Buttons -->
                <div class="social-buttons">
                    <button type="button" class="btn-social" aria-label="Войти через VK">
                        <x-fab-vk class="btn-icon" />
                    </button>
                    <button type="button" class="btn-social" aria-label="Войти через Яндекс">
                        <x-fab-yandex  class="btn-icon" />
                    </button>
                </div>

                <!-- Footer -->
                <footer class="auth-footer">
                    <p>Войдя, вы соглашаетесь с <a href="#">Условиями использования</a> и <a href="#">Политикой конфиденциальности</a></p>
                </footer>
            </article>
        </div>
    </div>
</div>
@endsection

<!-- Vanta Birds Background -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.birds.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof VANTA !== 'undefined') {
            VANTA.BIRDS({
                el: ".auth-page",
                mouseControls: true,
                touchControls: true,
                gyroControls: false,
                minHeight: 200.00,
                minWidth: 200.00,
                scale: 1.00,
                scaleMobile: 1.00,
                color1: 0xf2c118,
                color2: 0x6e40d9,
                colorMode: "lerp",
                wingSpan: 20.00,
                separation: 50.00,
                alignment: 90.00,
                quantity: 3.00
            });
        }
    });
</script>

@push('scripts')
@vite(['resources/js/auth.js'])
@endpush
