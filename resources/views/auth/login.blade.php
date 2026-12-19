@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
    <h1>Welcome back 👋</h1>
    <p class="muted">Your moments, memories and dreams are waiting.</p>

    <form method="post" action="{{ route('login') }}" class="form-stack">
        @csrf
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
        </label>
        <label>Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <label class="check"><input type="checkbox" name="remember" value="1" checked> Keep me signed in</label>
        <button class="button button-primary button-wide" type="submit">Open my diary</button>
    </form>

    <p class="auth-switch">New here? <a href="{{ route('register') }}">Create your free diary</a></p>
@endsection
