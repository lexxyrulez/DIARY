@extends('layouts.guest')

@section('title', 'Create your diary')

@section('content')
    <h1>Start your diary ✨</h1>
    <p class="muted">A private place for your moments, memories, wishes and goals.</p>

    <form method="post" action="{{ route('register') }}" class="form-stack">
        @csrf
        <label>Your name
            <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" maxlength="100">
        </label>
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
        </label>

        <fieldset class="gender-picker">
            <legend>I am…</legend>
            <label class="gender-option gender-female">
                <input type="radio" name="gender" value="female" required @checked(old('gender') === 'female')>
                <span class="gender-face">👩</span>
                <strong>Female</strong>
                <small>Includes a 🌸 period &amp; cycle tracker</small>
            </label>
            <label class="gender-option gender-male">
                <input type="radio" name="gender" value="male" required @checked(old('gender') === 'male')>
                <span class="gender-face">👨</span>
                <strong>Male</strong>
                <small>Includes a 💰 wealth history tracker</small>
            </label>
        </fieldset>

        <label>Password
            <input type="password" name="password" required minlength="8" autocomplete="new-password">
        </label>
        <label>Confirm password
            <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
        </label>
        <button class="button button-primary button-wide" type="submit">Create my diary</button>
    </form>

    <p class="auth-switch">Already have one? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
