<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#f5b800">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="My Diary">
    <title>@yield('title') · {{ config('app.name') }}</title>
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('icon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('app.css') }}?v={{ filemtime(public_path('app.css')) }}">
    <script defer src="{{ asset('app.js') }}?v={{ filemtime(public_path('app.js')) }}"></script>
</head>
<body class="guest">
    <div class="floaties" aria-hidden="true"><span>📸</span><span>🌠</span><span>✨</span><span>🎯</span><span>📅</span><span>🚀</span></div>
    <main class="auth-shell">
        <a class="auth-brand" href="{{ route('login') }}"><span class="brand-mark">📔</span> {{ config('app.name') }}</a>
        <div class="auth-card">
            @if (session('status'))
                <div class="notice notice-success" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="notice notice-error" role="alert">
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </div>
        <div class="install-panel" data-install-panel hidden>
            <button class="button button-light install-button" type="button">📲 Install the app</button>
            <p class="muted small" data-ios-install-help hidden>On iPhone: tap <strong>Share</strong> then <strong>Add to Home Screen</strong>.</p>
            <p class="muted small" data-browser-install-help hidden>Open your browser menu and choose <strong>Install app</strong> or <strong>Add to Home screen</strong>.</p>
        </div>
    </main>
</body>
</html>
