<div role="tabpanel" id="panel-appearance" class="settings-panel" aria-labelledby="tab-appearance" hidden>
    <div class="settings-card">
        <header class="settings-card-header">
            <h2 class="settings-card-title">Внешний вид</h2>
            <p class="settings-card-description">Настройте тему, плотность интерфейса и анимации</p>
        </header>

        <form action="{{ route('settings.appearance.update') }}" method="POST" class="settings-form">
            @method('PUT')
            @csrf

            <div class="settings-section">
                <h3 class="settings-section-title">Тема</h3>
                
                <div class="settings-theme-options">
                    <label class="settings-theme-option {{ (old('theme', auth()->user()->preferences?->theme ?? 'system') === 'light') ? 'settings-theme-option--active' : '' }}">
                        <input type="radio" name="theme" value="light" {{ (old('theme', auth()->user()->preferences?->theme ?? 'system') === 'light') ? 'checked' : '' }} class="settings-theme-input">
                        <div class="settings-theme-preview settings-theme-preview--light"></div>
                        <span class="settings-theme-label">Светлая</span>
                    </label>

                    <label class="settings-theme-option {{ (old('theme', auth()->user()->preferences?->theme ?? 'system') === 'dark') ? 'settings-theme-option--active' : '' }}">
                        <input type="radio" name="theme" value="dark" {{ (old('theme', auth()->user()->preferences?->theme ?? 'system') === 'dark') ? 'checked' : '' }} class="settings-theme-input">
                        <div class="settings-theme-preview settings-theme-preview--dark"></div>
                        <span class="settings-theme-label">Тёмная</span>
                    </label>

                    <label class="settings-theme-option {{ (old('theme', auth()->user()->preferences?->theme ?? 'system') === 'system') ? 'settings-theme-option--active' : '' }}">
                        <input type="radio" name="theme" value="system" {{ (old('theme', auth()->user()->preferences?->theme ?? 'system') === 'system') ? 'checked' : '' }} class="settings-theme-input">
                        <div class="settings-theme-preview settings-theme-preview--system"></div>
                        <span class="settings-theme-label">Системная</span>
                    </label>
                </div>
            </div>

            <div class="settings-section">
                <h3 class="settings-section-title">Плотность интерфейса</h3>
                
                <div class="settings-toggle">
                    <input type="checkbox" name="compact_mode" value="1" {{ old('compact_mode', auth()->user()->preferences?->compact_mode ?? false) ? 'checked' : '' }} class="settings-toggle-input" id="compact_mode">
                    <span class="settings-toggle-slider"></span>
                    <div class="settings-toggle-label">
                        <strong>Компактный режим</strong>
                        <span>Уменьшает отступы и размеры элементов</span>
                    </div>
                </div>
            </div>

            <div class="settings-section">
                <h3 class="settings-section-title">Анимации</h3>
                
                <div class="settings-toggle">
                    <input type="checkbox" name="animations" value="1" {{ old('animations', auth()->user()->preferences?->animations ?? true) ? 'checked' : '' }} class="settings-toggle-input" id="animations">
                    <span class="settings-toggle-slider"></span>
                    <div class="settings-toggle-label">
                        <strong>Включить анимации</strong>
                        <span>Плавные переходы и эффекты</span>
                    </div>
                </div>
            </div>

            <div class="settings-form-actions">
                <button type="submit" class="btn-accent btn-accent--indigo btn-accent--solid">
                    <x-bi-check class="btn-icon" /> Сохранить
                </button>
            </div>
        </form>
    </div>
</div>
