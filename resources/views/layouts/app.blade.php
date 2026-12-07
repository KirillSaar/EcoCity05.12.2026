@php
    $u = $header['user'];
    $is = fn (...$names) => request()->routeIs(...$names);
    $current = fn (...$names) => request()->routeIs(...$names) ? 'aria-current=page' : '';
    $myTeamActive = $header['teamId'] && request()->routeIs('teams.show', 'teams.edit')
        && (int) optional(request()->route('team'))->id === (int) $header['teamId'];
@endphp
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'EcoCity — чистый город начинается с тебя')</title>
    <meta name="description" content="@yield('description', 'EcoCity объединяет волонтёров для экологических мероприятий: уборка парков, берегов и улиц, озеленение города.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta property="og:title" content="@yield('title', 'EcoCity')">
    <meta property="og:description" content="@yield('description', 'Экологические мероприятия EcoCity')">
    <meta property="og:image" content="@yield('og_image', asset('images/hero.jpg'))">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ru_RU">
    <link rel="icon" href="{{ asset('logo/ecocity-emblem.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
<a class="skip" href="#main">Перейти к содержимому</a>

<header class="header">
    <div class="wrap head">
        <a class="brand" href="{{ route('home') }}" aria-label="EcoCity — на главную">
            <img src="{{ asset('logo/ecocity-emblem.svg') }}" alt="" width="44" height="44">
            <span class="brand-name">Eco<span>City</span></span>
        </a>

        <details class="nav-toggle">
            <summary><span class="burger" aria-hidden="true"></span><span>Меню</span></summary>
        </details>
        <nav class="main-nav" aria-label="Основная навигация">
                <a href="{{ route('home') }}" {{ $current('home') }}>Главная</a>
                <a href="{{ route('about') }}" {{ $current('about') }}>О компании</a>
                <a href="{{ route('events.index') }}" {{ $current('events.*') }}>Мероприятия</a>
                @guest
                    <a href="{{ route('volunteer') }}" {{ $current('volunteer', 'volunteer.*') }}>Как стать волонтёром</a>
                    <a class="nav-auth" href="{{ route('login') }}" {{ $current('login') }}>Вход</a>
                    <a class="nav-auth" href="{{ route('register') }}" {{ $current('register') }}>Регистрация</a>
                @else
                    <a href="{{ route('teams.index') }}" @if($is('teams.*') && ! $myTeamActive) aria-current="page" @endif>Команды</a>
                    @if($header['teamId'])
                        <a href="{{ route('teams.show', $header['teamId']) }}" @if($myTeamActive) aria-current="page" @endif>Моя команда</a>
                    @endif
                    @if($header['isAdmin'])
                        <a href="{{ route('users') }}" {{ $current('users', 'users.*') }}>Пользователи</a>
                        <a href="{{ route('applications') }}" {{ $current('applications', 'applications.*') }}>Заявки волонтёров
                            @if($header['pendingApplications'])<span class="badge" aria-label="на рассмотрении: {{ $header['pendingApplications'] }}">{{ $header['pendingApplications'] }}</span>@endif
                        </a>
                        <a href="{{ route('reports') }}" {{ $current('reports', 'reports.*') }}>Отчёты</a>
                        <a href="{{ route('audit') }}" {{ $current('audit') }}>Журнал</a>
                    @endif
                    <a class="nav-mobile-only" href="{{ route('notifications.index') }}" {{ $current('notifications.*') }}>Уведомления
                        @if($header['unread'])<span class="badge">{{ $header['unread'] }}</span>@endif
                    </a>
                    <a class="nav-mobile-only" href="{{ route('profile') }}" {{ $current('profile', 'profile.*') }}>Профиль</a>
                @endguest
        </nav>

        <div class="head-actions">
            @auth
                <a class="icon-btn" href="{{ route('notifications.index') }}" {{ $current('notifications.*') }}
                   aria-label="Уведомления, непрочитанных: {{ $header['unread'] }}" title="Уведомления">
                    <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M12 22a2.5 2.5 0 0 0 2.45-2h-4.9A2.5 2.5 0 0 0 12 22Zm7-6V11a7 7 0 0 0-5.5-6.84V3a1.5 1.5 0 0 0-3 0v1.16A7 7 0 0 0 5 11v5l-2 2v1h18v-1l-2-2Z" fill="currentColor"/></svg>
                    @if($header['unread'])<span class="badge badge-dot">{{ $header['unread'] > 99 ? '99+' : $header['unread'] }}</span>@endif
                </a>
            @endauth

            <details class="profile-menu">
                <summary class="profile-trigger @if($is('profile', 'profile.*', 'login', 'register')) is-active @endif"
                         aria-label="{{ $u ? 'Меню профиля: '.$u->name : 'Вход и регистрация' }}">
                    @auth
                        <span class="avatar" aria-hidden="true">{{ $header['initials'] }}</span>
                        <span class="profile-name">{{ \Illuminate\Support\Str::limit($u->name, 18) }}</span>
                    @else
                        <span class="avatar avatar-guest" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="22" height="22" focusable="false"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-4.42 0-8 2.24-8 5v2h16v-2c0-2.76-3.58-5-8-5Z" fill="currentColor"/></svg>
                        </span>
                        <span class="profile-name">Войти</span>
                    @endauth
                    <svg class="chevron" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </summary>

                <div class="profile-dropdown">
                    @auth
                        <div class="profile-card">
                            <span class="avatar avatar-lg" aria-hidden="true">{{ $header['initials'] }}</span>
                            <div>
                                <b>{{ $u->name }}</b>
                                <span class="muted">{{ $u->email }}</span>
                                <span class="role-tag">
                                    @if($header['isAdmin']) Администратор
                                    @elseif($header['isCaptain']) Капитан команды
                                    @else Волонтёр @endif
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('profile') }}" {{ $current('profile') }}>Мой профиль</a>
                        @if($header['teamId'])<a href="{{ route('teams.show', $header['teamId']) }}">Моя команда</a>@endif
                        @if(! $header['teamId'] && ! $header['isAdmin'])<a href="{{ route('teams.create') }}">Создать команду</a>@endif
                        <a href="{{ route('notifications.index') }}">Уведомления @if($header['unread'])<span class="badge">{{ $header['unread'] }}</span>@endif</a>
                        <a href="{{ route('profile.password.edit') }}" {{ $current('profile.password.*') }}>Сменить пароль</a>
                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-logout">Выход</button>
                        </form>
                    @else
                        <p class="dropdown-hint">Войдите, чтобы создать команду и участвовать в мероприятиях.</p>
                        <a class="btn btn-block" href="{{ route('login') }}">Вход</a>
                        <a class="btn btn-light btn-block" href="{{ route('register') }}">Регистрация</a>
                        <a class="dropdown-small" href="{{ route('volunteer') }}">Как стать волонтёром →</a>
                    @endauth
                </div>
            </details>
        </div>
    </div>
</header>

<main id="main">
    @if(session('success'))
        <div class="wrap notice" role="status">{{ session('success') }}</div>
    @endif
    @if(session('team_warning'))
        <div class="wrap notice notice-warn" role="status">{{ session('team_warning') }}</div>
    @endif
    @unless(View::hasSection('own_errors'))
        @include('partials.errors')
    @endunless
    @yield('content')
</main>

<footer class="footer">
    <div class="wrap footer-grid">
        <div>
            <img src="{{ asset('logo/ecocity-logo-white.svg') }}" alt="EcoCity" width="160" height="46">
            <p>Чистый город начинается с тебя. Присоединяйтесь к экологическим мероприятиям EcoCity.</p>
        </div>
        <div>
            <b>Контакты</b>
            <address>
                <p>Астана, ул. Кенесары, 40, офис 12</p>
                <p><a href="tel:+77172551234">+7 (7172) 55-12-34</a></p>
                <p><a href="mailto:info@ecocity.kz">info@ecocity.kz</a></p>
            </address>
        </div>
        <div>
            <b>Разделы</b>
            <ul class="footer-links">
                <li><a href="{{ route('home') }}">Главная</a></li>
                <li><a href="{{ route('about') }}">О компании</a></li>
                <li><a href="{{ route('events.index') }}">Мероприятия</a></li>
                <li><a href="{{ route('volunteer') }}">Как стать волонтёром</a></li>
            </ul>
        </div>
        <div>
            <b>Мы в соцсетях</b>
            <ul class="footer-links">
                <li><a href="https://instagram.com/ecocity" rel="noopener">Instagram</a></li>
                <li><a href="https://t.me/ecocity" rel="noopener">Telegram</a></li>
                <li><a href="https://youtube.com/@ecocity" rel="noopener">YouTube</a></li>
            </ul>
        </div>
    </div>
    <div class="wrap copyright">© {{ now()->year }} EcoCity. Все права защищены.</div>
</footer>
</body>
</html>
