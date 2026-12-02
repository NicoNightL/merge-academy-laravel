<header class="header">
    <div class="header-container">
        <div class="header-logo">
            <a href="{{ route('home') }}" class="brand-link" aria-label="MergeAcademy - Главная">
                <img src="{{ asset('images/logo.svg') }}" alt="MergeAcademy" class="brand-icon">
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
                        <div class="user-info">
                            <div class="user-item user-username">
                                <x-bi-person class="user-icon" /> {{ auth()->user()->name }}
                            </div>
                            <div class="user-item user-role">
                                <x-bi-award class="user-icon" /> {{ auth()->user()->role_name ?? 'Студент' }}
                            </div>
                            <div class="user-item user-email">
                                <x-bi-envelope class="user-icon" /> {{ auth()->user()->email }}
                            </div>
                        </div>
                        <div class="divider"></div>
                        <a href="{{ route('settings') }}" class="dropdown-item" role="menuitem">
                            <x-bi-gear class="dropdown-icon" /> Настройки
                        </a>
                        @can('admin.access')
                            <a href="{{ route('admin.index') }}" class="dropdown-item" role="menuitem">
                                <x-bi-tools class="dropdown-icon" /> Панель администратора
                            </a>
                        @endcan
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
