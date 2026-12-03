@php
    // Moderator stats
    $reportedContent = 0; // placeholder
    $resolvedReports = 0;
    $activeUsers = $stats['active_users'] ?? 0;
@endphp

<!-- Moderator Stats -->
<section class="dashboard-stats">
    <div class="dashboard-stats-grid">
        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--reports">
                <x-bi-flag class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $reportedContent }}</p>
                <p class="dashboard-stat-label">Жалоб на рассмотрении</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--resolved">
                <x-bi-check-circle class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $resolvedReports }}</p>
                <p class="dashboard-stat-label">Рассмотрено</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--users">
                <x-bi-people class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">{{ $activeUsers }}</p>
                <p class="dashboard-stat-label">Активных пользователей</p>
            </div>
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-icon dashboard-stat-icon--banned">
                <x-bi-person-x class="dashboard-stat-icon-svg" />
            </div>
            <div class="dashboard-stat-content">
                <p class="dashboard-stat-value">0</p>
                <p class="dashboard-stat-label">Заблокировано</p>
            </div>
        </article>
    </div>
</section>

<!-- Reports Queue -->
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Очередь модерации</h2>
            <p class="dashboard-section-subtitle">Контент, требующий проверки</p>
        </div>
    </header>

    <div class="dashboard-empty">
        <div class="dashboard-empty-icon">
            <x-bi-flag class="dashboard-empty-icon-svg" />
        </div>
        <h3 class="dashboard-empty-title">Жалоб пока нет</h3>
        <p class="dashboard-empty-text">Все сообщения рассмотрены. Новые жалобы будут появляться здесь.</p>
    </div>
</section>

<!-- Quick Actions for Moderator -->
<section class="dashboard-section">
    <header class="dashboard-section-header">
        <div>
            <h2 class="dashboard-section-title">Быстрые действия</h2>
            <p class="dashboard-section-subtitle">Инструменты модератора</p>
        </div>
    </header>

    <div class="dashboard-actions-grid">
        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--reports">
                <x-bi-flag class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Рассмотреть жалобы</h3>
            <p class="dashboard-action-text">Очередь модерации контента</p>
        </a>

        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--users">
                <x-bi-people class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Управление пользователями</h3>
            <p class="dashboard-action-text">Блокировки, предупреждения, роли</p>
        </a>

        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--content">
                <x-bi-search class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Проверка контента</h3>
            <p class="dashboard-action-text">Ручная проверка подозрительных материалов</p>
        </a>

        <a href="#" class="dashboard-action-card">
            <div class="dashboard-action-icon dashboard-action-icon--logs">
                <x-bi-journal-text class="dashboard-action-icon-svg" />
            </div>
            <h3 class="dashboard-action-title">Логи модерации</h3>
            <p class="dashboard-action-text">История действий модераторов</p>
        </a>
    </div>
</section>
