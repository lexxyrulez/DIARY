@extends('layouts.app')

@section('title', 'My account')

@section('content')
    @php($user = auth()->user())

    <div class="narrow">
        <div class="profile-head">
            <span class="avatar avatar-big">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            <div>
                <h1>{{ $user->name }}</h1>
                <p class="muted">Writing since {{ $user->created_at->format('F Y') }}</p>
            </div>
        </div>

        <div class="install-panel card" data-install-panel hidden>
            <h2>📲 Put the diary on your phone</h2>
            <button class="button button-primary install-button" type="button">Install the app</button>
            <p class="muted small" data-ios-install-help hidden>On iPhone: tap <strong>Share</strong> then <strong>Add to Home Screen</strong>.</p>
            <p class="muted small" data-browser-install-help hidden>Open your browser menu and choose <strong>Install app</strong> or <strong>Add to Home screen</strong>.</p>
        </div>

        <section class="card">
            <h2>👤 My details</h2>
            <form method="post" action="{{ route('profile.update') }}" class="form-stack">
                @csrf @method('PUT')
                <label>Name<input type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="100" required></label>
                <label>Email<input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
                <fieldset class="chip-set">
                    <legend>Gender</legend>
                    @foreach (\App\Models\User::GENDERS as $value => $label)
                        <label class="chip"><input type="radio" name="gender" value="{{ $value }}" @checked(old('gender', $user->gender) === $value)><span>{{ $value === 'female' ? '👩' : '👨' }} {{ $label }}</span></label>
                    @endforeach
                </fieldset>
                <p class="muted small">Women get the cycle tracker, men get the wealth history. Changing this hides the other section but keeps its records.</p>
                <label>Currency<input type="text" name="currency" value="{{ old('currency', $user->currency) }}" maxlength="8" required></label>
                <button class="button button-primary" type="submit">Save</button>
            </form>
        </section>

        <section class="card">
            <h2>🔒 Change password</h2>
            <form method="post" action="{{ route('profile.password') }}" class="form-stack">
                @csrf @method('PUT')
                <label>Current password<input type="password" name="current_password" required autocomplete="current-password"></label>
                <label>New password<input type="password" name="password" minlength="8" required autocomplete="new-password"></label>
                <label>Confirm new password<input type="password" name="password_confirmation" minlength="8" required autocomplete="new-password"></label>
                <button class="button button-quiet" type="submit">Change password</button>
            </form>
        </section>

        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button class="button button-light button-wide" type="submit">Log out</button>
        </form>

        <details class="card danger-zone">
            <summary>Delete my diary</summary>
            <p class="muted small">This deletes your account, every entry and every photo. It cannot be undone.</p>
            <form method="post" action="{{ route('profile.destroy') }}" class="form-stack" data-confirm="Delete your whole diary forever?">
                @csrf @method('DELETE')
                <label>Your password<input type="password" name="delete_password" required autocomplete="current-password"></label>
                <button class="button button-danger" type="submit">Delete everything</button>
            </form>
        </details>
    </div>
@endsection
