<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="{{ auth()->user()?->isFemale() ? '#e84a7f' : (auth()->check() ? '#1d4ed8' : '#f5b800') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="My Diary">
    <title>@yield('title', 'Home') · {{ config('app.name') }}</title>
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('icon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('app.css') }}?v={{ filemtime(public_path('app.css')) }}">
    <script defer src="{{ asset('app.js') }}?v={{ filemtime(public_path('app.js')) }}"></script>
</head>
<body class="@auth theme-{{ auth()->user()->gender }} @endauth @yield('body-class')" @if (session('celebrate')) data-celebrate @endif>
    @auth
        <header class="topbar">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">{{ auth()->user()->isFemale() ? '🌸' : '📘' }}</span>
                <span>{{ config('app.name') }}</span>
            </a>
            <form class="top-search" method="get" action="{{ route('notes.index') }}" role="search">
                <span aria-hidden="true">🔍</span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search your diary" aria-label="Search your diary">
            </form>
            <nav class="top-nav" aria-label="Main navigation">
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Today</a>
                <a class="{{ request()->routeIs('notes.*') ? 'active' : '' }}" href="{{ route('notes.index') }}">Entries</a>
                @if (auth()->user()->isFemale())
                    <a class="{{ request()->routeIs('cycle.*') ? 'active' : '' }}" href="{{ route('cycle.index') }}">Cycle</a>
                @else
                    <a class="{{ request()->routeIs('wealth.*') ? 'active' : '' }}" href="{{ route('wealth.index') }}">Wealth</a>
                @endif
                <a class="{{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}" title="Your account">
                    <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                </a>
            </nav>
        </header>
    @endauth

    @if (session('status'))
        <div class="toast" role="status" data-toast>{{ session('status') }}</div>
    @endif

    <main class="@yield('main-class', 'page')">
        @if ($errors->any())
            <div class="notice notice-error" role="alert">
                <strong>Please check:</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>

    @auth
        <nav class="tabbar" aria-label="Quick navigation">
            <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><span>🏠</span>Today</a>
            <a class="{{ request()->routeIs('notes.index', 'notes.edit') ? 'active' : '' }}" href="{{ route('notes.index') }}"><span>🗂️</span>Entries</a>
            <a class="tab-new" href="{{ route('notes.create', ['kind' => request('kind', 'note')]) }}" aria-label="New entry"><span>＋</span></a>
            @if (auth()->user()->isFemale())
                <a class="{{ request()->routeIs('cycle.*') ? 'active' : '' }}" href="{{ route('cycle.index') }}"><span>🌸</span>Cycle</a>
            @else
                <a class="{{ request()->routeIs('wealth.*') ? 'active' : '' }}" href="{{ route('wealth.index') }}"><span>💰</span>Wealth</a>
            @endif
            <a class="{{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}"><span>👤</span>Me</a>
        </nav>
    @endauth
</body>
</html>
