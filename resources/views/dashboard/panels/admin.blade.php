@php
    // Admin stats
    $totalUsers = $stats['users'] ?? 0;
    $totalTracks = $stats['tracks'] ?? 0;
    $totalOrders = $stats['orders'] ?? 0;
    $revenue = $stats['revenue'] ?? 0;
@endphp

<!-- Admin Stats -->
<section class="dashboard-stats">
    <div class="dashboard-stats-grid">
        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--users">
                <x-bi-people class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $totalUsers }}</p>
                <p class="dashboard-stat-label">Всего пользователей</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--tracks">
                <x-bi-collection class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $totalTracks }}</p>
                <p class="dashboard-stat-label">Всего курсов</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--orders">
                <x-bi-bag-fill class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $totalOrders }}</p>
                <p class="dashboard-stat-label">Заказов</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--revenue">
                <x-bi-currency-dollar class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ number_format($revenue / 100, 0, ',', ' ') }} ₽</p>
                <p class="dashboard-stat-label">Выручка</p>
            </div>
        </article>
    </div>
</section>

<!-- System Health -->
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Состояние системы</h2>
            <p class="dashboard-section-subtitle">Мониторинг и управление платформой</p>
        </div>
    </header>

    <div class="dashboard-system-grid">
        <article class="dashboard-system-card">
            <div class="dashboard-system-icon dashboard-system-icon--healthy">
                <x-bi-check-circle class="dashboard-system-icon-svg" />
            </div>
            <div class="dashboard-system-content">
                <h3 class="dashboard-system-title">База данных</h3>
                <p class="dashboard-system-status">Работает нормально</p>
            </div>
        </article>

        <article class="dashboard-system-card">
            <div class="dashboard-system-icon dashboard-system-icon--healthy">
                <x-bi-check-circle class="dashboard-system-icon-svg" />
            </div>
            <div class="dashboard-system-content">
                <h3 class="dashboard-system-title">Очереди</h3>
                <p class="dashboard-system-status">Обрабатываются</p>
            </div>
        </article>

        <article class="dashboard-system-card">
            <div class="dashboard-system-icon dashboard-system-icon--healthy">
                <x-bi-check-circle class="dashboard-system-icon-svg" />
            </div>
            <div class="dashboard-system-content">
                <h3 class="dashboard-system-title">Кэш</h3>
                <p class="dashboard-system-status">Активен</p>
            </div>
        </article>

        <article class="dashboard-system-card">
            <div class="dashboard-system-icon dashboard-system-icon--healthy">
                <x-bi-check-circle class="dashboard-system-icon-svg" />
            </div>
            <div class="dashboard-system-content">
                <h3 class="dashboard-system-title">Хранилище</h3>
                <p class="dashboard-system-status">{{ config('filesystems.disks.local.root') }} — OK</p>
            </div>
        </article>
    </div>
</section>

<!-- Quick Actions for Admin -->
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Администрирование</h2>
            <p class="dashboard-section-subtitle">Управление платформой</p>
        </div>
    </header>

    <div class="dashboard-actions-grid">
        <a href="{{ route('platform.index') }}" target="_blank" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--admin">
                <x-bi-tools class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Панель Orchid</h3>
            <p class="dashboard-action-text">Полное управление сущностями</p>
        </a>

        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--users">
                <x-bi-people class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Пользователи и роли</h3>
            <p class="dashboard-action-text">Управление доступом и правами</p>
        </a>

        <a href="{{ route('settings') }}" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--settings">
                <x-bi-gear class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Настройки сайта</h3>
            <p class="dashboard-action-text">Конфигурация платформы</p>
        </a>

        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--logs">
                <x-bi-terminal class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Логи и мониторинг</h3>
            <p class="dashboard-action-text">Системные логи и метрики</p>
        </a>
    </div>
</section>

<!-- Recent Activity -->
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Недавняя активность</h2>
            <p class="dashboard-section-subtitle">Последние действия на платформе</p>
        </div>
    </header>

    <div class="dashboard-activity-list">
        <div class="dashboard-activity-item">
            <div class="dashboard-activity-icon dashboard-activity-icon--user">
                <x-bi-person-plus class="dashboard-activity-icon-svg" />
            </div>
            <div class="dashboard-activity-content">
                <p class="dashboard-activity-text">Новый пользователь <strong>John Doe</strong> зарегистрировался</p>
                <span class="dashboard-activity-time">5 мин назад</span>
            </div>
        </div>

        <div class="dashboard-activity-item">
            <div class="dashboard-activity-icon dashboard-activity-icon--order">
                <x-bi-cart-check class="dashboard-activity-icon-svg" />
            </div>
            <div class="dashboard-activity-content">
                <p class="dashboard-activity-text">Заказ <strong>#12345</strong> оплачен (2,990 ₽)</p>
                <span class="dashboard-activity-time">12 мин назад</span>
            </div>
        </div>

        <div class="dashboard-activity-item">
            <div class="dashboard-activity-icon dashboard-activity-icon--track">
                <x-bi-journal-plus class="dashboard-activity-icon-svg" />
            </div>
            <div class="dashboard-activity-content">
                <p class="dashboard-activity-text">Курс <strong>«Laravel для начинающих»</strong> опубликован</p>
                <span class="dashboard-activity-time">1 час назад</span>
            </div>
        </div>

        <div class="dashboard-activity-item">
            <div class="dashboard-activity-icon dashboard-activity-icon--report">
                <x-bi-flag class="dashboard-activity-icon-svg" />
            </div>
            <div class="dashboard-activity-content">
                <p class="dashboard-activity-text">Жалоба на комментарий в курсе «Vue.js»</p>
                <span class="dashboard-activity-time">3 часа назад</span>
            </div>
        </div>
    </div>
</section>
