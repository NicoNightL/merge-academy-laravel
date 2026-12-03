@extends('layouts.app')

@section('title', 'MergeAcademy — Главная')

@section('content')
    <!-- Hero Section -->
    <section class="welcome-hero">
        <div class="welcome-hero-container">
            <!-- User Type Switcher -->
            <div class="welcome-switcher" role="tablist" aria-label="Тип пользователя">
                <button role="tab" id="tab-learner" class="welcome-switcher-btn welcome-switcher-btn--active" aria-selected="true" aria-controls="panel-learner" data-target="learner">
                    <x-bi-person class="welcome-switcher-icon" /> Я хочу учиться
                </button>
                <button role="tab" id="tab-creator" class="welcome-switcher-btn" aria-selected="false" aria-controls="panel-creator" data-target="creator">
                    <x-bi-person-plus class="welcome-switcher-icon" /> Я хочу создавать курсы
                </button>
            </div>

            <!-- Learner Panel (default) -->
            <div role="tabpanel" id="panel-learner" class="welcome-panel welcome-panel--active" aria-labelledby="tab-learner">
                <h1 class="welcome-hero-title">
                    Совмести изучение программирования<br>со своим увлечением!
                </h1>
                <p class="welcome-hero-text">
                    <strong>Добро пожаловать</strong> на наш сайт, где обучение программированию становится увлекательным и доступным!
                </p>
                <p class="welcome-hero-text">
                    Мы предлагаем курсы, которые помогут вам освоить программирование через <strong>практические задачи</strong> и <strong>творческие проекты</strong>, связанные с определённой тематикой — будь то рисование, дизайн, моделирование или иностранный язык.
                </p>
                <p class="welcome-hero-text">
                    Наша цель — сделать обучение интерактивным и интересным, чтобы каждый мог <strong>развивать свои навыки сразу в нескольких направлениях</strong> и в удобном формате!
                </p>
                <div class="welcome-hero-actions">
                    <a href="{{ route('courses.list') }}" class="btn-accent btn-accent--yellow btn-accent--solid welcome-hero-cta">
                        <x-bi-play-circle class="btn-icon" /> Начать проходить курсы
                    </a>
                    <a href="{{ route('authorization') }}" class="btn-accent btn-accent--indigo btn-accent--solid welcome-hero-secondary">
                        <x-bi-box-arrow-in-right class="btn-icon" /> Вход / Регистрация
                    </a>
                </div>
            </div>

            <!-- Creator Panel -->
            <div role="tabpanel" id="panel-creator" class="welcome-panel" aria-labelledby="tab-creator" hidden>
                <h1 class="welcome-hero-title">
                    Единая платформа<br>для создания курсов
                </h1>
                <p class="welcome-hero-text">
                    MergeAcademy — единая интегрированная среда для создания, редактирования, публикации
                    и управления учебными треками «Программирование», «Сельское хозяйство» и других направлений.
                </p>
                <p class="welcome-hero-text">
                    Автоматизируйте процессы разработки контента, контроля знаний и мотивации обучающихся
                    в современной LMS-платформе нового поколения.
                </p>
                <div class="welcome-hero-actions">
                    <a href="{{ route('authorization') }}" class="btn-accent btn-accent--yellow btn-accent--solid welcome-hero-cta">
                        <x-bi-plus-circle class="btn-icon" /> Создать курс
                    </a>
                    <a href="{{ route('authorization') }}" class="btn-accent btn-accent--indigo btn-accent--solid welcome-hero-secondary">
                        <x-bi-box-arrow-in-right class="btn-icon" /> Вход / Регистрация
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Platform Capabilities Section (for creators) -->
    <section class="welcome-platform" id="platform-capabilities">
        <div class="welcome-platform-container">
            <header class="welcome-section-header">
                <h2 class="welcome-section-title">Возможности платформы для создателей</h2>
                <p class="welcome-section-description">
                    Полный цикл управления образовательным контентом в единой интегрированной среде
                </p>
            </header>

            <div class="welcome-platform-grid">
                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-file-earmark-plus class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Создание треков</h3>
                    <p class="welcome-platform-card-text">
                        Визуальный конструктор: модули, уроки, теория, мультимедиа, практика, тесты — без кода.
                    </p>
                </article>

                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-pencil-square class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Редактирование контента</h3>
                    <p class="welcome-platform-card-text">
                        WYSIWYG с Markdown, LaTeX, встраиванием кода и видео. Версионирование и совместная работа.
                    </p>
                </article>

                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-globe class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Публикация и доступ</h3>
                    <p class="welcome-platform-card-text">
                        Гибкие настройки видимости: публичные, приватные, по расписанию. SEO, кастомные домены, CDN.
                    </p>
                </article>

                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-gear class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Управление треками</h3>
                    <p class="welcome-platform-card-text">
                        Админ-панель: мониторинг прогресса, аналитика, роли, геймификация, внешние интеграции.
                    </p>
                </article>

                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-code-slash class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Трек «Программирование»</h3>
                    <p class="welcome-platform-card-text">
                        Автопроверка кода (Judge0), 25+ языков, интерактивные консоли, шаблоны, CI/CD для задач.
                    </p>
                </article>

                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-flower1 class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Трек «Сельское хозяйство»</h3>
                    <p class="welcome-platform-card-text">
                        Агрономия, зоотехника, АТТ, precision farming, IoT, симуляторы, цифровые журналы.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <!-- Features for Learners (default visible) -->
    <section class="welcome-features welcome-platform" id="learner-features">
        <div class="welcome-platform-container">
            <header class="welcome-section-header">
                <h2 class="welcome-section-title">Что тебя ждёт</h2>
                <p class="welcome-section-description">
                    Участники смогут не только изучить программирование,
                    но и применить его в своих увлечениях!
                </p>
            </header>

            <div class="welcome-platform-grid">
                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-code-square class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Практические задания</h3>
                    <p class="welcome-platform-card-text">Решай реальные задачи, применяя код сразу на практике</p>
                </article>

                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-clipboard-check class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Интерактивные тесты</h3>
                    <p class="welcome-platform-card-text">Проверяй знания через увлекательные тесты и квизы</p>
                </article>

                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-palette class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Творческие проекты</h3>
                    <p class="welcome-platform-card-text">Создавай уникальные проекты на стыке кода и искусства</p>
                </article>
            </div>
        </div>
    </section>
    <!-- Flexible Schedule for Learners -->
    <section class="welcome-benefits" id="learner-benefits">
        <div class="welcome-benefits-container">
            <header class="welcome-section-header">
                <h2 class="welcome-section-title">Гибкий график</h2>
                <p class="welcome-section-description">Выстраивай своё расписание, легко совмещай работу и учёбу!</p>
            </header>

            <div class="welcome-benefits-grid">
                <div class="welcome-benefit">
                    <div class="welcome-benefit-icon">
                        <x-bi-book class="welcome-benefit-icon-svg" />
                    </div>
                    <div class="welcome-benefit-content">
                        <h3 class="welcome-benefit-title">Изучай теорию</h3>
                        <p class="welcome-benefit-text">В удобном формате и в своём темпе</p>
                    </div>
                </div>

                <div class="welcome-benefit">
                    <div class="welcome-benefit-icon">
                        <x-bi-list-task class="welcome-benefit-icon-svg" />
                    </div>
                    <div class="welcome-benefit-content">
                        <h3 class="welcome-benefit-title">Выполняй задачи</h3>
                        <p class="welcome-benefit-text">Практические упражнения с автопроверкой</p>
                    </div>
                </div>

                <div class="welcome-benefit">
                    <div class="welcome-benefit-icon">
                        <x-bi-graph-up class="welcome-benefit-icon-svg" />
                    </div>
                    <div class="welcome-benefit-content">
                        <h3 class="welcome-benefit-title">Развивай навыки</h3>
                        <p class="welcome-benefit-text">Отслеживай прогресс и достигай целей</p>
                    </div>
                </div>

                <div class="welcome-benefit">
                    <div class="welcome-benefit-icon">
                        <x-bi-lightning class="welcome-benefit-icon-svg" />
                    </div>
                    <div class="welcome-benefit-content">
                        <h3 class="welcome-benefit-title">Погружайся в творчество</h3>
                        <p class="welcome-benefit-text">Программирование как инструмент самовыражения</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Features for Creators (hidden by default) -->
    <section class="welcome-features welcome-features--creator welcome-platform" id="creator-features" hidden>
        <div class="welcome-platform-container">
            <header class="welcome-section-header">
                <h2 class="welcome-section-title">Инструменты для создателей</h2>
                <p class="welcome-section-description">
                    Профессиональные средства автоматизации создания и управления контентом
                </p>
            </header>

            <div class="welcome-platform-grid">
                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-diagram-3 class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Визуальный конструктор</h3>
                    <p class="welcome-platform-card-text">Drag-and-drop структура курса: разделы → модули → уроки → задания. Превью в реальном времени</p>
                </article>

                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-terminal class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Автопроверка кода</h3>
                    <p class="welcome-platform-card-text">Judge0 кластер: 25+ языков, кастомные лимиты, sandbox, плагины для специфических задач</p>
                </article>

                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-lightning-charge class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Автогенерация вариантов</h3>
                    <p class="welcome-platform-card-text">Параметрические задачи: один шаблон — сотни уникальных вариантов для каждого студента</p>
                </article>

                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-bar-chart class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Аналитика и отчёты</h3>
                    <p class="welcome-platform-card-text">Дашборды в реальном времени, heatmaps, предиктивная аналитика отсева, экспорт в BI</p>
                </article>

                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-shield-lock class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Академическая честность</h3>
                    <p class="welcome-platform-card-text">Прокторнинг, плагиат-чекер, рандомизация, защита от копирования, защищённый браузер</p>
                </article>

                <article class="welcome-platform-card">
                    <div class="welcome-platform-card-icon">
                        <x-bi-plug class="welcome-platform-card-icon-svg" />
                    </div>
                    <h3 class="welcome-platform-card-title">Интеграции</h3>
                    <p class="welcome-platform-card-text">LTI 1.3, SCORM, xAPI, REST API, Webhooks, SSO (SAML/OIDC), календари, мессенджеры</p>
                </article>
            </div>
        </div>
    </section>

    <!-- Tracks Showcase (for both) -->
    <section class="welcome-audience">
        <div class="welcome-audience-container">
            <header class="welcome-section-header">
                <h2 class="welcome-section-title">Предметные треки</h2>
                <p class="welcome-section-description">Каждый трек — полноценная предметная среда со своими инструментами и методикой</p>
            </header>

            <div class="welcome-audience-grid">
                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-code-slash class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Программирование</h3>
                    <p class="welcome-audience-card-text">
                        <strong>Языки:</strong> Python, JS/TS, Go, Rust, C++, Java, C#, PHP, SQL и 15+ других.<br>
                        <strong>Стек:</strong> веб, бэкенд, фронтенд, DevOps, ML, Data Science, конкурентное программирование.<br>
                        <strong>Инструменты:</strong> встроенные IDE, Docker, Git, CI/CD, базы данных, микросервисы.
                    </p>
                </article>

                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-flower1 class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Сельское хозяйство</h3>
                    <p class="welcome-audience-card-text">
                        <strong>Направления:</strong> растениеводство, животноводство, АТТ, агрохимия, почвоведение.<br>
                        <strong>Технологии:</strong> precision farming, дроны/спутники, IoT-датчики, телематика техники.<br>
                        <strong>Инструменты:</strong> GIS-карты полей, симуляторы, цифровые журналы, DSS-системы.
                    </p>
                </article>

                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-cpu class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Инженерия и CAD</h3>
                    <p class="welcome-audience-card-text">
                        <strong>Области:</strong> механика, электроника, ПЛК, робототехника, аддитивные технологии.<br>
                        <strong>Софт:</strong> Fusion 360, SolidWorks, KiCad, TIA Portal, Codesys.<br>
                        <strong>Практика:</strong> виртуальные стенды, цифровые двойники, G-code валидация.
                    </p>
                </article>

                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-palette class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Дизайн и медиа</h3>
                    <p class="welcome-audience-card-text">
                        <strong>Направления:</strong> UI/UX, 3D, motion, game art, генеративный дизайн.<br>
                        <strong>Инструменты:</strong> Figma, Blender, Unity/Godot, шейдеры, процедурная генерация.<br>
                        <strong>Проекты:</strong> портфолио-ориентированные треки с реальными брифами.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <!-- For Whom Section (for learners) -->
    <section class="welcome-audience" id="learner-audience">
        <div class="welcome-audience-container">
            <header class="welcome-section-header">
                <h2 class="welcome-section-title">Для кого?</h2>
            </header>

            <div class="welcome-audience-grid">
                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-mortarboard class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Студентов и школьников</h3>
                    <p class="welcome-audience-card-text">
                        Тех, кто хочет совместить изучение программирования с другими увлечениями:
                        рисованием, музыкой или иностранными языками.
                    </p>
                </article>

                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-brush class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Творческих людей</h3>
                    <p class="welcome-audience-card-text">
                        Художников и дизайнеров, желающих интегрировать программирование
                        в свои проекты и узнать новое.
                    </p>
                </article>

                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-person-fill class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Самоучек</h3>
                    <p class="welcome-audience-card-text">
                        Людей, желающих самостоятельно изучать программирование
                        в удобном формате, сочетая с любимыми занятиями.
                    </p>
                </article>

                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-briefcase class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Профессионалов</h3>
                    <p class="welcome-audience-card-text">
                        Специалистов, стремящихся развивать навыки программирования
                        и применять их в профессиональной деятельности.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <!-- Target Audience for Creators (hidden by default) -->
    <section class="welcome-audience welcome-audience--creator" id="creator-audience" hidden>
        <div class="welcome-audience-container">
            <header class="welcome-section-header">
                <h2 class="welcome-section-title">Кому подходит платформа для создания</h2>
                <p class="welcome-section-description">Роли и сценарии использования в единой экосистеме</p>
            </header>

            <div class="welcome-audience-grid">
                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-person-badge class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Преподаватели и методисты</h3>
                    <p class="welcome-audience-card-text">
                        <strong>Задача:</strong> создать качественный контент без технической рутины.<br>
                        <strong>Решение:</strong> визуальный конструктор, автопроверка кода, шаблоны задач, версионирование.<br>
                        <strong>Результат:</strong> фокус на методике, треки готовы за дни, а не месяцы.
                    </p>
                </article>

                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-building class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Университеты и корпорации</h3>
                    <p class="welcome-audience-card-text">
                        <strong>Задача:</strong> единая LMS с интеграцией в корпоративную экосистему.<br>
                        <strong>Решение:</strong> LTI 1.3, SSO (SAML/OIDC), аудит, изоляция тенантов, SLA, on-premise.<br>
                        <strong>Результат:</strong> соответствие требованиям инфобезопасности, централизованная аналитика.
                    </p>
                </article>

                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-gear-wide-connected class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Разработчики и интеграторы</h3>
                    <p class="welcome-audience-card-text">
                        <strong>Задача:</strong> встраивание в существующую инфраструктуру, кастомные типы заданий.<br>
                        <strong>Решение:</strong> REST API, вебхуки, xAPI, плагины проверки, расширение геймификации.<br>
                        <strong>Результат:</strong> полная гибкость интеграции, открытая архитектура.
                    </p>
                </article>

                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-mortarboard class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Студенты и обучающиеся</h3>
                    <p class="welcome-audience-card-text">
                        <strong>Задача:</strong> мотивация, практика, мгновенная обратная связь.<br>
                        <strong>Решение:</strong> автопроверка кода 25+ языков, адаптивная сложность, геймификация, сертификаты.<br>
                        <strong>Результат:</strong> высокая вовлеченность от первого «Hello World» до pet-проектов.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <!-- Testimonials for Learners (default visible) -->
    <section class="welcome-testimonials welcome-audience" id="learner-testimonials">
        <div class="welcome-audience-container">
            <header class="welcome-section-header">
                <h2 class="welcome-section-title">Отзывы участников</h2>
                <p class="welcome-section-description">Истории тех, кто уже совместил программирование со своими увлечениями</p>
            </header>

            <div class="welcome-audience-grid">
                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-chat-left-text class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Алина, 24 года — Дизайнер</h3>
                    <p class="welcome-audience-card-text">
                        «Merge Academy перевернул моё представление об обучении! 
                        Теперь я создаю интерактивные арт-проекты, которые впечатляют клиентов»
                    </p>
                </article>

                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-chat-left-text class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Дмитрий, 28 лет — Frontend-разработчик</h3>
                    <p class="welcome-audience-card-text">
                        «Как разработчик с 5-летним опытом пришёл за новыми подходами — не ошибся. 
                        Курс по генеративному дизайну открыл неожиданные способы применения JS»
                    </p>
                </article>

                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-chat-left-text class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Алина, 25 лет — Художник цифрового искусства</h3>
                    <p class="welcome-audience-card-text">
                        «Это магия! Я всегда боялась кода, но здесь через рисование освоила базовый JavaScript. 
                        Теперь мои проекты нравятся заказчикам в 3 раза чаще!»
                    </p>
                </article>

                <article class="welcome-audience-card">
                    <div class="welcome-audience-card-icon">
                        <x-bi-chat-left-text class="welcome-audience-card-icon-svg" />
                    </div>
                    <h3 class="welcome-audience-card-title">Сергей, 22 года — Студент, основатель стартапа</h3>
                    <p class="welcome-audience-card-text">
                        «Нашёл подход, которого не было в вузе: код через творчество. 
                        За 2 месяца запустил свой SaaS-проект, используя навыки с курсов»
                    </p>
                </article>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="welcome-cta" id="learner-cta">
        <div class="welcome-cta-container">
            <header class="welcome-section-header">
                <h2 class="welcome-section-title">Готов начать обучение?</h2>
                <p class="welcome-section-description">Присоединяйся к тысячам студентов, которые уже учатся через творчество</p>
            </header>

            <ul class="welcome-cta-features">
                <li class="welcome-cta-feature">
                    <div class="welcome-cta-feature-icon">
                        <x-bi-rocket-takeoff class="welcome-cta-feature-icon-svg" />
                    </div>
                    <div class="welcome-cta-feature-content">
                        <strong class="welcome-cta-feature-title">Обучение через творчество</strong>
                        <span class="welcome-cta-feature-text">Погружайся в программирование, создавая крутые проекты: цифровой арт, электронную музыку, дизайн сайтов и собственные игры.</span>
                    </div>
                </li>

                <li class="welcome-cta-feature">
                    <div class="welcome-cta-feature-icon">
                        <x-bi-palette class="welcome-cta-feature-icon-svg" />
                    </div>
                    <div class="welcome-cta-feature-content">
                        <strong class="welcome-cta-feature-title">Индивидуальный подход</strong>
                        <span class="welcome-cta-feature-text">Не просто учись кодить — осваивай то, что тебе интересно! Визуальные эффекты, веб-дизайн, геймдев — выбирай своё направление.</span>
                    </div>
                </li>

                <li class="welcome-cta-feature">
                    <div class="welcome-cta-feature-icon">
                        <x-bi-graph-up class="welcome-cta-feature-icon-svg" />
                    </div>
                    <div class="welcome-cta-feature-content">
                        <strong class="welcome-cta-feature-title">Развитие креативности + hard skills</strong>
                        <span class="welcome-cta-feature-text">Прокачиваешь не только код, но и гибкое мышление, умение решать нестандартные задачи и воплощать идеи в жизнь.</span>
                    </div>
                </li>

                <li class="welcome-cta-feature">
                    <div class="welcome-cta-feature-icon">
                        <x-bi-file-earmark-code class="welcome-cta-feature-icon-svg" />
                    </div>
                    <div class="welcome-cta-feature-content">
                        <strong class="welcome-cta-feature-title">Реальные проекты в портфолио</strong>
                        <span class="welcome-cta-feature-text">Уже во время обучения разработаешь свой проект, который сможешь показать работодателям или заказчикам.</span>
                    </div>
                </li>

                <li class="welcome-cta-feature">
                    <div class="welcome-cta-feature-icon">
                        <x-bi-people class="welcome-cta-feature-icon-svg" />
                    </div>
                    <div class="welcome-cta-feature-content">
                        <strong class="welcome-cta-feature-title">Комьюнити единомышленников</strong>
                        <span class="welcome-cta-feature-text">Обсуждай идеи, получай обратную связь и вдохновляйся вместе с такими же увлечёнными людьми.</span>
                    </div>
                </li>

                <li class="welcome-cta-feature">
                    <div class="welcome-cta-feature-icon">
                        <x-bi-clock class="welcome-cta-feature-icon-svg" />
                    </div>
                    <div class="welcome-cta-feature-content">
                        <strong class="welcome-cta-feature-title">Гибкий график под твой ритм</strong>
                        <span class="welcome-cta-feature-text">Можно учиться в удобное время — без стресса, в комфортном темпе, даже если у тебя учёба или работа.</span>
                    </div>
                </li>
            </ul>

            <div class="welcome-cta-buttons">
                <a href="{{ route('courses.list') }}" class="btn-accent btn-accent--yellow btn-accent--solid welcome-cta-button">
                    <x-bi-play-circle class="btn-icon" /> Начать обучение
                </a>
                <a href="{{ route('authorization') }}" class="btn-accent btn-accent--indigo btn-accent--solid welcome-cta-button welcome-cta-button--secondary">
                    <x-bi-box-arrow-in-right class="btn-icon" /> Вход / Регистрация
                </a>
            </div>
        </div>
    </section><section class="welcome-cta welcome-cta--creator" id="creator-cta" hidden>
        <div class="welcome-cta-container">
            <header class="welcome-section-header">
                <h2 class="welcome-section-title">Готов создавать курсы?</h2>
                <p class="welcome-section-description">Инструменты нового поколения для авторов образовательного контента</p>
            </header>

            <ul class="welcome-cta-features">
                <li class="welcome-cta-feature">
                    <div class="welcome-cta-feature-icon">
                        <x-bi-rocket-takeoff class="welcome-cta-feature-icon-svg" />
                    </div>
                    <div class="welcome-cta-feature-content">
                        <strong class="welcome-cta-feature-title">Быстрый старт</strong>
                        <span class="welcome-cta-feature-text">Готовые шаблоны треков — разверни и адаптируй под свои задачи за 15 минут.</span>
                    </div>
                </li>

                <li class="welcome-cta-feature">
                    <div class="welcome-cta-feature-icon">
                        <x-bi-shield-check class="welcome-cta-feature-icon-svg" />
                    </div>
                    <div class="welcome-cta-feature-content">
                        <strong class="welcome-cta-feature-title">Enterprise-ready</strong>
                        <span class="welcome-cta-feature-text">Ролевая модель, аудит, SSO, изоляция тенантов, SLA, on-premise вариант.</span>
                    </div>
                </li>

                <li class="welcome-cta-feature">
                    <div class="welcome-cta-feature-icon">
                        <x-bi-cpu class="welcome-cta-feature-icon-svg" />
                    </div>
                    <div class="welcome-cta-feature-content">
                        <strong class="welcome-cta-feature-title">Автопроверка из коробки</strong>
                        <span class="welcome-cta-feature-text">Judge0 кластер включён: 25+ языков, кастомные лимиты, sandbox.</span>
                    </div>
                </li>

                <li class="welcome-cta-feature">
                    <div class="welcome-cta-feature-icon">
                        <x-bi-diagram-3 class="welcome-cta-feature-icon-svg" />
                    </div>
                    <div class="welcome-cta-feature-content">
                        <strong class="welcome-cta-feature-title">Визуальный конструктор</strong>
                        <span class="welcome-cta-feature-text">Создание курсов без кода: drag-and-drop, превью, версионирование.</span>
                    </div>
                </li>

                <li class="welcome-cta-feature">
                    <div class="welcome-cta-feature-icon">
                        <x-bi-graph-up class="welcome-cta-feature-icon-svg" />
                    </div>
                    <div class="welcome-cta-feature-content">
                        <strong class="welcome-cta-feature-title">Аналитика и отчёты</strong>
                        <span class="welcome-cta-feature-text">Дашборды в реальном времени, экспорт в BI, алерты, предиктивная аналитика.</span>
                    </div>
                </li>

                <li class="welcome-cta-feature">
                    <div class="welcome-cta-feature-icon">
                        <x-bi-plug class="welcome-cta-feature-icon-svg" />
                    </div>
                    <div class="welcome-cta-feature-content">
                        <strong class="welcome-cta-feature-title">Интеграции</strong>
                        <span class="welcome-cta-feature-text">LTI, SCORM, xAPI, REST API, Webhooks, SSO, календари, мессенджеры.</span>
                    </div>
                </li>
            </ul>

            <div class="welcome-cta-buttons">
                <a href="{{ route('authorization') }}" class="btn-accent btn-accent--yellow btn-accent--solid welcome-cta-button">
                    <x-bi-plus-circle class="btn-icon" /> Создать курс
                </a>
                <a href="#platform-capabilities" class="btn-accent btn-accent--teal welcome-cta-button welcome-cta-button--secondary">
                    <x-bi-info-circle class="btn-icon" /> Возможности платформы
                </a>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="welcome-newsletter">
        <div class="welcome-newsletter-container">
            <header class="welcome-section-header">
                <h2 class="welcome-section-title">Подпишитесь на обновления</h2>
                <p class="welcome-section-description">Новые фичи, кейсы внедрения, лучшие практики автопроверки и геймификации</p>
            </header>

            <form class="welcome-newsletter-form" id="subscriptionForm" action="#" method="POST">
                @csrf
                <div class="welcome-newsletter-fields">
                    <div class="welcome-newsletter-field">
                        <label for="name" class="welcome-newsletter-label">
                            Имя <span class="welcome-newsletter-required" title="Обязательное поле">*</span>
                        </label>
                        <input type="text" id="name" name="name" placeholder="Ваше имя" required class="welcome-newsletter-input">
                    </div>

                    <div class="welcome-newsletter-field">
                        <label for="surname" class="welcome-newsletter-label">
                            Фамилия
                        </label>
                        <input type="text" id="surname" name="surname" placeholder="Ваша фамилия" class="welcome-newsletter-input">
                    </div>

                    <div class="welcome-newsletter-field">
                        <label for="email" class="welcome-newsletter-label">
                            Email <span class="welcome-newsletter-required" title="Обязательное поле">*</span>
                        </label>
                        <input type="email" id="email" name="email" placeholder="example@mail.com" required class="welcome-newsletter-input">
                    </div>

                    <div class="welcome-newsletter-field welcome-newsletter-field--checkbox">
                        <input type="checkbox" id="agree" name="agree" required class="welcome-newsletter-checkbox">
                        <label for="agree" class="welcome-newsletter-label welcome-newsletter-label--checkbox">
                            Я согласен получать информационные и рекламные сообщения
                            <span class="welcome-newsletter-required" title="Обязательное поле">*</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-accent btn-accent--indigo btn-accent--solid welcome-newsletter-submit">
                    Подписаться
                </button>
            </form>
        </div>
    </section>



    <!-- Vanta.js Dots Background -->
    <script src="https://cdn.jsdelivr.net/npm/three@0.134.0/build/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.dots.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof VANTA !== 'undefined' && document.querySelector('.welcome-hero')) {
                VANTA.DOTS({
                    el: ".welcome-hero",
                    mouseControls: true,
                    touchControls: true,
                    gyroControls: false,
                    minHeight: 200.00,
                    minWidth: 200.00,
                    scale: 1.00,
                    scaleMobile: 1.00,
                    spacing: 30.00,
                    showLines: false,
                    color: 0x6366f1,
                    backgroundColor: 0x0b1622,
                    color2: 0xa855f7
                });
            }
        });
    </script>
@vite(['resources/js/welcome.js'])@endsection


