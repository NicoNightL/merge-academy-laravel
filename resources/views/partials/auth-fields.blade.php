@if ($formRoute === 'register')
    <div>
        <label for="name" class="sr-only">Имя</label>
        <input id="name" name="name" type="text" required autocomplete="name" 
               class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm" 
               placeholder="Имя" value="{{ old('name') }}">
    </div>
@endif

<div>
    <label for="email" class="sr-only">Email</label>
    <input id="email" name="email" type="email" required autocomplete="email" 
           class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 @if ($formRoute === 'register') rounded-b-md @else rounded-t-md @endif focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm" 
           placeholder="Email" value="{{ old('email') }}">
</div>

<div>
    <label for="password" class="sr-only">Пароль</label>
    <input id="password" name="password" type="password" required autocomplete="current-password" 
           class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 @if ($formRoute === 'register') rounded-b-md @else rounded-b-md @endif focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm" 
           placeholder="Пароль">
</div>

@if ($formRoute === 'register')
    <div>
        <label for="password_confirmation" class="sr-only">Подтверждение пароля</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" 
               class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm" 
               placeholder="Подтвердите пароль">
    </div>
@endif

<div class="flex items-center justify-between">
    <div class="flex items-center">
        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
        <label for="remember" class="ml-2 block text-sm text-gray-900">Запомнить меня</label>
    </div>

    @if ($formRoute === 'login')
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                Забыли пароль?
            </a>
        @endif
    @endif
</div>