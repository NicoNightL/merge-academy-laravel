<p align="center"><img src="public/images/logo.svg" width="500" alt="Merge Academy Logo"></a></p>

<div align="center">

[![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP_8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL_19-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)](https://postgresql.org)
[![Redis](https://img.shields.io/badge/Redis_8-DC382D?style=for-the-badge&logo=redis&logoColor=white)](https://redis.io)

![Blade](https://img.shields.io/badge/Blade-FF2D20?logo=laravel&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-1BC0D0?logo=alpine.js&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?logo=vite&logoColor=white)

![Mailpit](https://img.shields.io/badge/Mailpit-4A90D9?logo=gmail&logoColor=white)
![Judge0 CE](https://img.shields.io/badge/Judge0_CE-000000?logo=codeforces&logoColor=white)
![YooKassa](https://img.shields.io/badge/YooKassa-00B3FF?logo=paypal&logoColor=white)
![Orchid](https://img.shields.io/badge/Orchid-2E86C1?logo=laravel&logoColor=white)
![Laravel Sanctum](https://img.shields.io/badge/Laravel_Sanctum-FF2D20?logo=laravel&logoColor=white)
![Laravel Socialite](https://img.shields.io/badge/Laravel_Socialite-FF2D20?logo=laravel&logoColor=white)
![Laravel Pint](https://img.shields.io/badge/Laravel_Pint-FF2D20?logo=laravel&logoColor=white)
![Pest](https://img.shields.io/badge/Pest-9445F5?logo=php&logoColor=white)

**Современная обучающая платформа, созданная на базе Laravel 13, Alpine.js и PostgreSQL**

</div>

---

![Banner](https://img.shields.io/badge/Merge%20Academy-Laravel%2013-FF2D20?style=for-the-badge&logo=laravel&logoColor=white&labelColor=1a1a2e)

<details>
<summary><b>🚀 Оглавление</b></summary>

- [📖 О проекте](#-о-проекте)
- [⚙️ Технологический стек](#️-технологический-стек)
  - [Backend](#backend)
  - [Frontend (Web)](#frontend-web)
  - [Infrastructure (Docker)](#infrastructure-docker)
  - [DevOps / Quality](#devops--quality)
  - [Документация используемых технологий](#документация-используемых-технологий)
    - [Laravel Docs](#laravel-docs)
    - [Other Docs](#other-docs)
- [🛠 Разработка](#-разработка)
  - [Сервер](#сервер)
  - [Пошаговый цикл разработки (Git)](#пошаговый-цикл-разработки-git)
- [Техническое задание](#техническое-задание)
- [Архитектура](#архитектура)
- [База данных](#база-данных)
- [API](#api)
- [Файловая структура проекта](#файловая-структура-проекта)
- [Документация проекта](#документация-проекта)

</details>

## 📖 О проекте

LMS (Learning Management System) платформа для курсов.

В современном мире цифровые технологии и творчество всё чаще переплетаются, создавая новые возможности для самореализации и профессионального роста. Однако большинство образовательных платформ по программированию предлагают стандартные курсы, не учитывающие индивидуальные интересы обучающихся. Это снижает мотивацию и вовлечённость, особенно у тех, кто хочет совмещать технические навыки с творческими увлечениями.

Образовательный сайт "Merge Academy" решает эту проблему, предлагая уникальный подход к обучению программированию через интеграцию с творческими направлениями – рисованием, музыкой, дизайном и другими хобби. Актуальность проекта обусловлена следующими факторами:

- **Персонализированное обучение** – пользователи смогут изучать программирование на примерах, связанных с их увлечениями, что повысит интерес и эффективность усвоения материала.
- **Развитие междисциплинарных навыков** – проект помогает объединить технические и творческие компетенции, что востребовано в таких профессиях, как маркетолог, веб-дизайнер, 2D- и 3D-художник и т.д.
- **Повышение мотивации** – связь программирования с личными интересами делает процесс обучения более увлекательным и осмысленным.

Интегрированный электронный учебный курс представляет собой совокупность учебных материалов, объединённых в единую структуру и содержащих теоретические сведения, практические задания, тестирование, мультимедийный контент и средства контроля успеваемости.

## ⚙️ Технологический стек

### Backend

| Категория | Технология/Версия | Значок |
|-----------|-------------------|--------|
| **Language** | PHP 8.5.12 | ![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white) |
| **Framework** | Laravel 13.43.0 | ![Laravel](https://img.shields.io/badge/Laravel-FF2D20?logo=laravel&logoColor=white)  |
| **API Auth** | Laravel Sanctum | ![Laravel Sanctum](https://img.shields.io/badge/Laravel_Sanctum-FF2D20?logo=laravel&logoColor=white) |
| **OAuth** | Socialite (Google, GitHub, VK, Yandex, Telegram) | ![Laravel Socialite](https://img.shields.io/badge/Laravel_Socialite-FF2D20?logo=laravel&logoColor=white) |
| **Permissions** | Laravel Permission | ![Laravel Permission](https://img.shields.io/badge/Laravel_Permission-FF2D20?logo=laravel&logoColor=white) |
| **Activity Log** | Laravel Activity Log | ![Laravel Activity Log](https://img.shields.io/badge/Laravel_Activity_Log-FF2D20?logo=laravel&logoColor=white) |
| **Tags** | Laravel Tags | ![Laravel Tags](https://img.shields.io/badge/Laravel_Tags-FF2D20?logo=laravel&logoColor=white) |
| **Media Library** | Laravel Media Library | ![Laravel Media Library](https://img.shields.io/badge/Laravel_Media_Library-FF2D20?logo=laravel&logoColor=white) |
| **Slugs** | Laravel Sluggable | ![Laravel Sluggable](https://img.shields.io/badge/Laravel_Sluggable-FF2D20?logo=laravel&logoColor=white) |
| **Queue/Jobs** | Laravel Horizon (Redis) | ![Laravel Horizon](https://img.shields.io/badge/Laravel_Horizon-FF2D20?logo=laravel&logoColor=white) |
| **Scheduling** | Laravel Scheduler | ![Laravel Scheduler](https://img.shields.io/badge/Laravel_Scheduler-FF2D20?logo=laravel&logoColor=white) |
| **Validation** | Laravel Form Requests | ![Laravel Form Requests](https://img.shields.io/badge/Laravel_Form_Requests-FF2D20?logo=laravel&logoColor=white) |
| **API Resources** | Laravel Eloquent API Resources | ![Laravel Eloquent API Resources](https://img.shields.io/badge/Laravel_Eloquent_API_Resources-FF2D20?logo=laravel&logoColor=white) |
| **Admin Panel** | Orchid v14 | ![Orchid](https://img.shields.io/badge/Orchid-2E86C1?logo=laravel&logoColor=white) |
| **Payments** | YooKassa SDK PHP (ЮKassa) | ![YooKassa](https://img.shields.io/badge/YooKassa-00B3FF?logo=paypal&logoColor=white) |
| **PDF Certificates** | DomPDF + Browsershot | ![DomPDF](https://img.shields.io/badge/DomPDF-EB5E28?logo=ilovepdf&logoColor=white) ![Browsershot](https://img.shields.io/badge/Browsershot-000000?logo=googlechrome&logoColor=white) |

### Frontend (Web)

| Категория | Технология/Версия | Значок |
|-----------|-------------------|--------|
| **Templating** | Blade | ![Blade](https://img.shields.io/badge/Blade-FF2D20?logo=laravel&logoColor=white) |
| **Styling** | Tailwind CSS | ![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?logo=tailwindcss&logoColor=white) |
| **JS Interactivity** | Alpine.js v3 | ![Alpine.js](https://img.shields.io/badge/Alpine.js-1BC0D0?logo=alpine.js&logoColor=white) |
| **Icons (Blade)** | Blade Icons + Blade FontAwesome Free + Blade Heroicons + Blade Tabler Icons | ![Blade Icons](https://img.shields.io/badge/Blade_Icons-FF2D20?logo=laravel&logoColor=white) ![Blade FontAwesome Free](https://img.shields.io/badge/Blade_FontAwesome_Free-339AF0?logo=fontawesome&logoColor=white) ![Blade Heroicons](https://img.shields.io/badge/Blade_Heroicons-0EA5E9?logo=materialdesignicons&logoColor=white) ![Blade Tabler Icons](https://img.shields.io/badge/Blade_Tabler_Icons-009688?logo=materialdesignicons&logoColor=white) |
| **Build Tool** | Vite 8 + Laravel Vite Plugin | ![Vite](https://img.shields.io/badge/Vite-646CFF?logo=vite&logoColor=white) ![Laravel Vite Plugin](https://img.shields.io/badge/Laravel_Vite_Plugin-FF2D20?logo=laravel&logoColor=white) |

### Infrastructure (Docker)

| Категория | Технология/Версия | Значок |
|-----------|-------------------|--------|
| **Database** | PostgreSQL 19 (alpine) | ![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?logo=postgresql&logoColor=white) |
| **Cache/Queue** | Redis 8 (alpine) | ![Redis](https://img.shields.io/badge/Redis-DC382D?logo=redis&logoColor=white) |
| **Email Dev** | Mailpit | ![Mailpit](https://img.shields.io/badge/Mailpit-4A90D9?logo=gmail&logoColor=white) |
| **Code Runner** | Judge0 CE | ![Judge0 CE](https://img.shields.io/badge/Judge0_CE-000000?logo=codeforces&logoColor=white) |

### DevOps / Quality

| Категория | Технология/Версия | Значок |
|-----------|-------------------|--------|
| **Testing** | Pest 4 + Laravel Pest Plugin | ![Pest](https://img.shields.io/badge/Pest-9445F5?logo=php&logoColor=white) ![Laravel Pest Plugin](https://img.shields.io/badge/Laravel_Pest_Plugin-FF2D20?logo=laravel&logoColor=white) |
| **Analysis** | PHPStan/Larastan | ![PHPStan](https://img.shields.io/badge/PHPStan-0066CC?logo=php&logoColor=white) ![Larastan](https://img.shields.io/badge/Larastan-FF2D20?logo=laravel&logoColor=white) |
| **Code Style** | Laravel Pint | ![Laravel Pint](https://img.shields.io/badge/Laravel_Pint-FF2D20?logo=laravel&logoColor=white) |

### Документация используемых технологий

#### Laravel Docs

[![Laravel](https://img.shields.io/badge/Laravel%20EN-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/framework/docs)
[![Laravel](https://img.shields.io/badge/Laravel%20RU-FF2D20?logo=laravel&logoColor=white)](https://laravel.su/docs/13.x/installation)
[![Blade](https://img.shields.io/badge/Blade%20EN-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/framework/docs/13.x/blade)
[![Blade](https://img.shields.io/badge/Blade%20RU-FF2D20?logo=laravel&logoColor=white)](https://laravel.su/docs/13.x/blade)
[![Laravel Vite Plugin](https://img.shields.io/badge/Laravel_Vite_Plugin%20EN-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/framework/docs/vite)
[![Laravel Vite Plugin](https://img.shields.io/badge/Laravel_Vite_Plugin%20RU-FF2D20?logo=laravel&logoColor=white)](https://laravel.su/docs/13.x/vite)
[![Laravel Sanctum](https://img.shields.io/badge/Laravel_Sanctum%20EN-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/framework/docs/13.x/sanctum)
[![Laravel Sanctum](https://img.shields.io/badge/Laravel_Sanctum%20RU-FF2D20?logo=laravel&logoColor=white)](https://laravel.su/docs/13.x/sanctum)
[![Laravel Socialite](https://img.shields.io/badge/Laravel_Socialite%20EN-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/framework/docs/socialite)
[![Laravel Socialite](https://img.shields.io/badge/Laravel_Socialite%20RU-FF2D20?logo=laravel&logoColor=white)](https://laravel.su/docs/13.x/socialite)
[![Laravel Pest Plugin](https://img.shields.io/badge/Laravel_Pest_Plugin%20EN-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/framework/docs/testing)
[![Laravel Pest Plugin](https://img.shields.io/badge/Laravel_Pest_Plugin%20RU-FF2D20?logo=laravel&logoColor=white)](https://laravel.su/docs/13.x/testing)
[![Laravel Pint](https://img.shields.io/badge/Laravel_Pint%20EN-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/framework/docs/pint)
[![Laravel Pint](https://img.shields.io/badge/Laravel_Pint%20RU-FF2D20?logo=laravel&logoColor=white)](https://laravel.su/docs/13.x/pint)

#### Other Docs

[![PHP](https://img.shields.io/badge/PHP%20EN-777BB4?logo=php&logoColor=white)](https://www.php.net/manual/en/)
[![PHP](https://img.shields.io/badge/PHP%20RU-777BB4?logo=php&logoColor=white)](https://www.php.net/manual/ru/)
[![Alpine.js](https://img.shields.io/badge/Alpine.js%20EN-1BC0D0?logo=alpine.js&logoColor=white)](https://alpinejs.dev/start-here)
[![Alpine.js](https://img.shields.io/badge/Alpine.js%20RU-1BC0D0?logo=alpine.js&logoColor=white)](https://alpinejs.dragomano.ru/start-here/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com/docs/installation/using-vite)
[![Vite](https://img.shields.io/badge/Vite-646CFF?logo=vite&logoColor=white)](https://vite-docs.ru/guide/)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL%20EN-4169E1?logo=postgresql&logoColor=white)](https://www.postgresql.org/docs/19/index.html)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL%20RU-4169E1?logo=postgresql&logoColor=white)](https://postgrespro.ru/docs/postgresql/current/index)
[![Redis](https://img.shields.io/badge/Redis%20EN-DC382D?logo=redis&logoColor=white)](https://redis.io/docs/latest/)
[![Mailpit](https://img.shields.io/badge/Mailpit%20EN-4A90D9?logo=gmail&logoColor=white)](https://mailpit.axllent.org/docs/)
[![Judge0 CE](https://img.shields.io/badge/Judge0_CE%20EN-000000?logo=codeforces&logoColor=white)](https://ce.judge0.com/)
[![YooKassa](https://img.shields.io/badge/YooKassa%20RU-00B3FF?logo=paypal&logoColor=white)](https://yookassa.ru/docs)
[![Orchid](https://img.shields.io/badge/Orchid%20EN-2E86C1?logo=laravel&logoColor=white)](https://orchid.software/en/docs/)
[![Orchid](https://img.shields.io/badge/Orchid%20RU-2E86C1?logo=laravel&logoColor=white)](https://orchid.software/ru/docs/)
[![Pest](https://img.shields.io/badge/Pest%20EN-9445F5?logo=php&logoColor=white)](https://pestphp.com/docs/installation)
[![PHPStan](https://img.shields.io/badge/PHPStan%20EN-0066CC?logo=php&logoColor=white)](https://phpstan.org/documentation)
[![Larastan](https://img.shields.io/badge/Larastan%20EN-FF2D20?logo=laravel&logoColor=white)](https://packagist.org/packages/larastan/larastan)
[![DomPDF](https://img.shields.io/badge/DomPDF%20EN-EB5E28?logo=ilovepdf&logoColor=white)](https://github.com/dompdf/dompdf)
[![Browsershot](https://img.shields.io/badge/Browsershot%20EN-000000?logo=googlechrome&logoColor=white)](https://spatie.be/docs/browsershot/v4/introduction)
[![MDN Web Docs](https://img.shields.io/badge/MDN_Web_Docs%20EN-000000?logo=mdnwebdocs&logoColor=white)](https://developer.mozilla.org)
[![Docker](https://img.shields.io/badge/Docker%20EN-2496ED?logo=docker&logoColor=white)](https://docs.docker.com)

## 🛠 Разработка

### Сервер

**Запуск сборки Docker:**
```bash
docker-compose up -d --build
```

**Запуск dev сервера:**
```bash
composer run dev # запуск сервера проекта для разработки с hotswap
```

Страницы:

- [Главная страница](http://localhost:8000/)
- [Mailpit](http://localhost:8025/)

### Пошаговый цикл разработки (Git)

**1. Начало работы:** Убедитесь, что вы находитесь в ветке `develop` и она содержит актуальные данные.
```bash
git checkout develop
git pull origin develop
```

**2. Создание фичи:** Создайте отдельную ветку для вашей задачи.
```bash
git checkout -b feature/*
```

**3. Разработка:** Пишите код, делайте частые локальные коммиты по мере готовности.
```bash
git add .
git commit -m "Текст описывающий изменения"
```

**4. Слияние с develop:** Вернитесь в `develop`, слейте изменения и отправьте на сервер.
```bash
git checkout develop
git merge feature/*
git push origin develop
```
*(После этого локальную и удаленную ветку `feature/*` можно удалить).*
```bash
git branch -d feature/*
```

**5. Финальный релиз:** Когда в `develop` собрано достаточно изменений, влейте их в ветку `main`.
```bash
git checkout main
git merge develop
git push origin main
```

**6. Фиксация релиза:** Создайте тег, чтобы легко откатиться назад, если потребуется.
```bash
git tag v1.0.0
git push origin v1.0.0
```

Префиксы веток (Branch prefixes):
- feature/... (или feat/...) — разработка нового функционала.
- fix/... (или bugfix/...) — исправление багов в процессе разработки.
- hotfix/... — срочное исправление критического бага, который уже попал на продакшен (создаётся напрямую от main).
- refactor/... — рефакторинг кода без изменения его внешнего поведения (например, вынос логики из контроллера в Service или Action).
- chore/... — рутинные задачи, не затрагивающие бизнес-логику (обновление пакетов Composer/NPM, настройка конфигов, CI/CD, линтеров).
- docs/... — изменение документации (README, Swagger/OpenAPI, комментарии).
- test/... — добавление или исправление тестов (Pest, PHPUnit).

Формат сообщения (Conventional commits):
- feat: — добавление новой функциональности.
- fix: — исправление багов.
- refactor: — рефакторинг кода без изменения логики.
- migrate: — изменения в базе данных.
- chore: — рутинные задачи, обновление зависимостей, настройка окружения.
- docs: — обновление документации.
- test: — написание или обновление тестов.

## Техническое задание

> [!note] Аннотация
> Настоящее техническое задание определяет требования к разработке веб-ориентированной информационной системы для автоматизации процессов создания, редактирования, публикации, модерации и прохождения интегрированных электронных учебных курсов. Особенностью системы является персонализированное обучение на примерах, связанных с творческими увлечениями обучающихся (рисование, музыка, дизайн и другие хобби), что повышает мотивацию, вовлечённость и эффективность усвоения материала. Система предназначена для образовательных учреждений и корпоративных центров обучения, обеспечивая единую интегрированную среду для взаимодействия разработчиков контента, модераторов, кураторов и обучающихся.
>  
> Документ разработан в соответствии с ГОСТ 34.602-89 «Информационная технология. Комплекс стандартов на автоматизированные системы. Техническое задание на создание автоматизированной системы».
> 
> [Техническое задание](docs/tech-spec-merge-academy.pdf)

## Архитектура



## База данных

**Миграция базы данных:**
```bash
php artisan migrate
```

## API

API (Application Programming Interface)

## Файловая структура проекта

```
merge-academy-laravel/
├── app/
│   ├── Enums/                    # 13 перечислений (статусы, типы, редкость)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/V1/           # 16 API контроллеров (Achievement, Auth, Certificate, CodeTask, Enrollment, Lesson, Module, Order, Payment, PromoCode, QuizQuestion, Section, Submission, Track, User)
│   │   │   └── Web/              # 2 веб-контроллера (Auth, Settings)
│   │   ├── Requests/             # 20 Form Request классов
│   │   └── Resources/            # 16 API Resources (коллекции + одиночные)
│   ├── Models/
│   │   ├── Auth/                 # User, Role, Permission, SocialAccount
│   │   ├── Catalog/              # 8 моделей (Track, Module, Section, Lesson, Tag, Judge0Language)
│   │   ├── Commerce/             # 8 моделей (Order, OrderItem, Payment, PaymentEvent, PromoCode, Refund)
│   │   ├── Gamification/         # 5 моделей (Achievement, UserAchievement, XpEvent, UserActivityDay, UserSectionStat)
│   │   ├── Learning/             # 12 моделей (CodeTask, QuizQuestion, Submission, Enrollment, LessonProgress, Comment)
│   │   └── Service/              # 4 модели (AppSettings, Certificate, SocialAccount, UserPreference)
│   ├── Orchid/                   # Админ-панель (13 экранов + Presenters)
│   ├── Policies/                 # Политики авторизации
│   ├── Providers/                # Сервис-провайдеры
│   └── Services/                 # 11 сервисов (Achievement, Certificate, CodeTask, Enrollment, Judge0, Lesson, Payment, Quiz, Section, Track, Xp)
├── bootstrap/                    # Laravel bootstrap
├── bootstrapcache/               # Кэш bootstrap
├── config/                       # 13 конфигурационных файлов (app, auth, cache, database, judge0, mail, permission, platform, queue, services, session, logging, filesystems)
├── database/
│   ├── migrations/               # Миграции БД
│   ├── Factories/                # Фабрики для тестов
│   └── Seeders/                  # Сидеры
├── docker/                       # Docker конфигурация
├── docs/                         # Документация
├── public/                       # Публичная директория
├── resources/
│   ├── css/                      # Стили (base, components, layout, pages, utilities)
│   ├── js/                       # JavaScript
│   └── views/                    # Blade шаблоны (auth, courses, dashboard, layouts, settings, components, partials)
├── routes/
│   ├── api.php                   # API маршруты
│   ├── web.php                   # Веб маршруты
│   ├── platform.php              # Платформенные маршруты
│   └── console.php               # Консольные команды
├── storage/                      # Логи, кэш, файлы
├── tests/                        # Тесты (Pest)
├── vendor/                       # Composer зависимости
└── Корневые файлы:
    ├── AGENTS.md, CLAUDE.md      # Инструкции для AI агентов
    ├── artisan                   # CLI Laravel
    ├── composer.json / lock      # PHP зависимости
    ├── package.json / lock       # JS зависимости
    ├── phpunit.xml               # Конфигурация тестов
    ├── docker-compose.yml        # Docker Compose
    ├── boost.json                # Laravel Boost конфигурация
    ├── opencode.json             # OpenCode конфигурация
    └── skills-lock.json          # Заблокированные навыки
```

## Документация проекта

- [Техническое задание](docs/tech-spec-merge-academy.pdf)
- [Архитектура]()
- [База данных]()
- [API]()
- [Развёртывание]()
