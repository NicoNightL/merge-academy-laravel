<header class="header">
    <div class="header-logo">
        <a href="{{ route('home') }}" class="flex items-center">
            <img src="{{ asset('images/logo.svg') }}" alt="MergeAcademy Logo" class="h-8 w-auto">
        </a>
    </div>
    
    <nav class="header-nav">
        <a href="{{ route('courses.list') }}" class="btn btn-outline-to-solid btn-courses" title="Курсы">
            <i class="fa-solid fa-star mr-2"></i> Курсы
        </a>
        <a href="{{ route('tasks.index') }}" class="btn btn-outline-to-solid btn-tasks" title="Задачи">
            <i class="fa-solid fa-list mr-2"></i> Задачи
        </a>
        
        @auth
            <div class="profile-container relative">
                <button class="btn-profile flex items-center justify-center w-10 h-10 rounded-full bg-slate-800 hover:bg-slate-700 transition-colors" id="profileBtn" title="Профиль">
                    @if (auth()->user()->avatar_type === 'image')
                        <img src="{{ asset('uploads/avatars/' . auth()->user()->avatar_value) }}" alt="Аватар" class="w-full h-full rounded-full object-cover">
                    @else
                        <i class="fa-solid {{ auth()->user()->avatar_value }} text-2xl text-indigo-400"></i>
                    @endif
                </button>
                <div class="dropdown-menu absolute right-0 top-full mt-2 w-64 bg-white rounded-lg shadow-lg border border-slate-200 py-2 opacity-0 invisible transform -translate-y-2 transition-all duration-200 z-50" id="dropdownMenu">
                    <div class="user-info px-4 py-3 border-b border-slate-100">
                        <span class="user-item user-username flex items-center gap-2 text-slate-700">
                            <i class="fa-solid fa-user text-indigo-500"></i> {{ auth()->user()->name }}
                        </span>
                        <span class="user-item user-role flex items-center gap-2 text-slate-500 text-sm">
                            <i class="fa-solid fa-fire-flame-curved text-amber-500"></i> {{ auth()->user()->role_name ?? 'Студент' }}
                        </span>
                        <span class="user-item user-email flex items-center gap-2 text-slate-500 text-sm">
                            <i class="fa-solid fa-envelope text-indigo-500"></i> {{ auth()->user()->email }}
                        </span>
                    </div>
                    <div class="divider my-2 border-t border-slate-100"></div>
                    <a href="{{ route('settings') }}" class="dropdown-item flex items-center gap-2 px-4 py-2 text-slate-700 hover:bg-slate-50 transition-colors">
                        <i class="fa-solid fa-gear text-indigo-500"></i> Настройки
                    </a>
                    @can('admin.access')
                        <a href="{{ route('admin.index') }}" class="dropdown-item flex items-center gap-2 px-4 py-2 text-slate-700 hover:bg-slate-50 transition-colors">
                            <i class="fa-solid fa-screwdriver-wrench text-indigo-500"></i> Панель администратора
                        </a>
                    @endcan
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item flex items-center gap-2 px-4 py-2 text-red-600 hover:bg-red-50 transition-colors w-full text-left">
                            <i class="fa-solid fa-right-from-bracket text-red-500"></i> Выйти
                        </button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('authorization') }}" class="btn btn-primary flex items-center gap-2" title="Вход / Регистрация">
                <i class="fa-solid fa-right-to-bracket mr-2"></i> Вход / Регистрация
            </a>
        @endauth
    </nav>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const profileBtn = document.getElementById('profileBtn');
        const dropdownMenu = document.getElementById('dropdownMenu');
        
        if (profileBtn && dropdownMenu) {
            profileBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdownMenu.classList.toggle('show');
            });
            
            document.addEventListener('click', function() {
                dropdownMenu.classList.remove('show');
            });
            
            dropdownMenu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    });
</script>