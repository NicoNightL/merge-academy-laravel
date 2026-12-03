<div role="tabpanel" id="panel-profile" class="settings-panel settings-panel--active" aria-labelledby="tab-profile">
    <div class="settings-card">
        <header class="settings-card-header">
            <h2 class="settings-card-title">Профиль</h2>
            <p class="settings-card-description">Управляйте своей публичной информацией</p>
        </header>

        <form action="{{ route('settings.profile.update') }}" method="POST" enctype="multipart/form-data" class="settings-form">
            @method('PUT')
            @csrf

            <div class="settings-form-row">
                <div class="settings-avatar-section">
                    <div class="settings-avatar-preview">
                        @if (auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="Текущий аватар" class="settings-avatar-image">
                        @else
                            <div class="settings-avatar-placeholder">
                                <span class="settings-avatar-initials">{{ auth()->user()->avatar_initials }}</span>
                            </div>
                        @endif
                    </div>
                    <label for="avatar" class="settings-avatar-upload">
                        <x-bi-camera class="settings-avatar-upload-icon" />
                        <span>Загрузить аватар</span>
                    </label>
                    <input type="file" id="avatar" name="avatar" accept="image/*" class="settings-file-input" hidden>
                    
                    @if (auth()->user()->avatar_type === 'image' && auth()->user()->avatar_value)
                        <button type="submit" name="remove_avatar" value="1" class="settings-avatar-remove" 
                                onclick="return confirm('Удалить аватар? Будут использованы инициалы.')">
                            <x-bi-trash class="settings-avatar-remove-icon" />
                            <span>Удалить аватар</span>
                        </button>
                    @endif
                    
                    <p class="settings-avatar-hint">JPG, PNG или WebP. Максимум 2 МБ.</p>
                </div>

                <div class="settings-form-fields">
                    <div class="settings-field">
                        <label for="name" class="settings-label">Имя <span class="settings-required" aria-hidden="true">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" class="settings-input" required autocomplete="name">
                        @error('name')
                            <p class="settings-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="settings-field">
                        <label for="email" class="settings-label">Email <span class="settings-required" aria-hidden="true">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="settings-input" required autocomplete="email">
                        @error('email')
                            <p class="settings-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="settings-field">
                        <label for="bio" class="settings-label">О себе</label>
                        <textarea id="bio" name="bio" rows="4" class="settings-textarea" placeholder="Расскажите о себе...">{{ old('bio', auth()->user()->preferences?->bio ?? '') }}</textarea>
                        <p class="settings-hint">Максимум 500 символов. Видно другим пользователям.</p>
                    </div>
                </div>
            </div>

            <div class="settings-form-actions">
                <button type="submit" class="btn-accent btn-accent--indigo btn-accent--solid">
                    <x-bi-check class="btn-icon" /> Сохранить изменения
                </button>
            </div>
        </form>
    </div>
</div>