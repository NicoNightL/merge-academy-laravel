<footer class="footer">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-brand">
                @auth
                    <a href="{{ route('dashboard') }}" class="brand-link" aria-label="MergeAcademy - Дашборд">
                @else
                    <a href="{{ route('home') }}" class="brand-link" aria-label="MergeAcademy - Главная">
                @endauth
                    <x-brand-icon variant="full" class="brand-icon" />
                </a>
                <p class="brand-description">
                    Ваш надёжный партнёр в сфере IT-образования. Мы делаем технологии доступными для каждого.
                </p>
                <div class="social-icons" role="list" aria-label="Социальные сети">
                    <a href="#" class="social-link" aria-label="GitHub" role="listitem">
                        <x-bi-github />
                    </a>
                    <a href="#" class="social-link" aria-label="Telegram" role="listitem">
                        <x-bi-telegram />
                    </a>
                    <a href="#" class="social-link" aria-label="YouTube" role="listitem">
                        <x-bi-youtube />
                    </a>
                </div>
            </div>

            <div class="footer-columns">
                <div class="footer-column">
                    <h4 class="footer-heading">Компания</h4>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">О нас</a></li>
                        <li><a href="#" class="footer-link">Контакты</a></li>
                        <li><a href="#" class="footer-link">Поддержка</a></li>
                        <li><a href="#" class="footer-link">Отзывы</a></li>
                        <li><a href="#" class="footer-link">Новости</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4 class="footer-heading">Сообщество</h4>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">Статьи</a></li>
                        <li><a href="#" class="footer-link">Форум</a></li>
                        <li><a href="#" class="footer-link">Мероприятия</a></li>
                        <li><a href="#" class="footer-link">Блог</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4 class="footer-heading">Самообучение</h4>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">Документация</a></li>
                        <li><a href="#" class="footer-link">Видеоуроки</a></li>
                        <li><a href="#" class="footer-link">Примеры кода</a></li>
                        <li><a href="#" class="footer-link">Тесты</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4 class="footer-heading">Информация</h4>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">Пользовательское соглашение</a></li>
                        <li><a href="#" class="footer-link">Политика конфиденциальности</a></li>
                        <li><a href="#" class="footer-link">Часто задаваемые вопросы (F.A.Q.)</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <p class="copyright">&copy; {{ date('Y') }} MergeAcademy. Все права защищены.</p>
                <div class="footer-legal">
                    <a href="#" class="legal-link">Пользовательское соглашение</a>
                    <a href="#" class="legal-link">Политика конфиденциальности</a>
                </div>
            </div>
        </div>
    </div>
</footer>
