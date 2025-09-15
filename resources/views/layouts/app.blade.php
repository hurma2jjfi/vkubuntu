<!DOCTYPE html>
<html lang="ru" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/css/profile.css', 'resources/css/feed.css', 'resources/css/friends.css', 'resources/css/edit.css'])
</head>
<body>
    <header class="header">
    @auth
        @if (Auth::user()->avatar)
            <div class="name__flex">
            <span>{{ Auth::user()->name }}</span>
            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="аватар" class="header-avatar">
            </div>
        @else
            <img src="{{ asset('images/prof.png') }}" alt="аватар" class="header-avatar">
        @endif
    @else
    <div class="elif__wrap">
        <a href="{{ route('login') }}" class="header-link">Войти</a>
        <a href="{{ route('register') }}" class="header-link">Регистрация</a>
    </div>
    @endauth
    </header>

    <div class="wrapper__col">
    @auth
    <nav class="left-links">
            <ul class="links__nav">
                <li><a href="{{ route('profile.show') }}">Моя страница</a></li>
                <li><a href="{{ route('news/feed') }}">Новости</a></li>
                <li><a href="{{ route('friends.index') }}">Друзья</a></li>
                <li><a href="{{ route('messages.index') }}">Сообщения</a></li>
                <li><a href="{{ route('settings.index') }}">Настройки</a></li>
                 <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button class="logout" type="submit">Выйти</button>
                </form>
            </ul>
            <div class="language__wrapper">
                <p>Язык: Русский</p>
                <p>Тема: Светлая</p>
                @auth
                <p>Привет, {{ Auth::user()->name . '!' }}</p>
                @endauth
            </div>
        </nav>
    @endauth

    <div class="container">
        @yield('sidebar')
        @yield('content')
    </div>
    
    </div>

@vite(['resources/js/app.js'])
</body>
</html>
