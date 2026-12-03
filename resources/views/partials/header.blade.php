<header class="header">
    <div class="header-container">
        <div class="header-logo">
            @auth
                <a href="{{ route('dashboard') }}" class="brand-link" aria-label="MergeAcademy - Дашборд">
            @else
                <a href="{{ route('home') }}" class="brand-link" aria-label="MergeAcademy - Главная">
            @endauth
                <x-brand-icon variant="full" class="brand-icon" />
            </a>
        </div>

        <nav class="header-nav" role="navigation" aria-label="Основная навигация">
            <a href="{{ route('courses.list') }}" class="btn-accent btn-accent--yellow" title="Курсы">
                <x-bi-journal-bookmark class="btn-icon" /> Курсы
            </a>
            <a href="{{ route('tasks.index') }}" class="btn-accent btn-accent--teal" title="Задачи">
                <x-bi-check-lg class="btn-icon" /> Задачи
            </a>

            @auth
                <div class="profile-container" role="region" aria-label="Профиль пользователя">
                    <button class="btn-profile" id="profileBtn" title="Профиль" aria-expanded="false" aria-haspopup="true">
                        @if (auth()->user()->avatar_type === 'image')
                            <img src="{{ asset('uploads/avatars/' . auth()->user()->avatar_value) }}" alt="Аватар" class="avatar-image">
                        @else
                            <x-bi-person-circle class="avatar-icon" />
                        @endif
                    </button>
                    <div class="dropdown-menu" id="dropdownMenu" role="menu" aria-orientation="vertical">
                        <div class="dropdown-header">
                            <div class="dropdown-user-avatar">
                                @if (auth()->user()->avatar_type === 'image')
                                    <img src="{{ asset('uploads/avatars/' . auth()->user()->avatar_value) }}" alt="Аватар">
                                @else
                                    <x-bi-person-circle class="dropdown-avatar-icon" />
                                @endif
                            </div>
                            <div class="dropdown-user-info">
                                <p class="dropdown-user-name" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</p>
                                <p class="dropdown-user-email" title="{{ auth()->user()->email }}">{{ auth()->user()->email }}</p>
                                <p class="dropdown-user-role" title="{{ auth()->user()->role_name ?? 'Студент' }}">
                                    <x-bi-award class="dropdown-role-icon" /> {{ auth()->user()->role_name ?? 'Студент' }}
                                </p>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        
                        <a href="{{ route('dashboard') }}" class="dropdown-item" role="menuitem">
                            <x-bi-speedometer2 class="dropdown-icon" /> Дашборд
                        </a>
                        <a href="#" class="dropdown-item" role="menuitem">
                            <x-bi-trophy class="dropdown-icon" /> Достижения
                        </a>
                        <a href="{{ route('settings') }}" class="dropdown-item" role="menuitem">
                            <x-bi-gear class="dropdown-icon" /> Настройки
                        </a>
                        @can('admin.access')
                            <a href="{{ route('platform.index') }}" class="dropdown-item" role="menuitem" target="_blank">
                                <x-bi-tools class="dropdown-icon" /> Панель администратора
                            </a>
                        @endcan
                        
                        <div class="dropdown-divider"></div>
                        
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="dropdown-item dropdown-item-danger" role="menuitem">
                                <x-bi-box-arrow-right class="dropdown-icon" /> Выйти
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('authorization') }}" class="btn-accent btn-accent--indigo btn-accent--solid" title="Вход / Регистрация">
                    <x-bi-box-arrow-in-right class="btn-icon" /> Вход / Регистрация
                </a>
            @endauth
        </nav>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const profileBtn = document.getElementById('profileBtn');
        const dropdownMenu = document.getElementById('dropdownMenu');

        if (profileBtn && dropdownMenu) {
            profileBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                const isOpen = dropdownMenu.classList.toggle('show');
                profileBtn.setAttribute('aria-expanded', isOpen);
            });

            document.addEventListener('click', function() {
                dropdownMenu.classList.remove('show');
                if (profileBtn) profileBtn.setAttribute('aria-expanded', 'false');
            });

            dropdownMenu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    });
</script>
