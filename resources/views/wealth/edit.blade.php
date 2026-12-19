@extends('layouts.app')

@section('title', 'Edit entry')
@section('body-class', 'theme-wealth')

@section('content')
    <div class="narrow">
        <a class="back-link" href="{{ route('wealth.index') }}">‹ Wealth history</a>
        <h1>Edit entry</h1>
        <section class="card">
            <form method="post" action="{{ route('wealth.update', $entry) }}" class="form-stack">
                @csrf @method('PUT')
                @include('wealth.form', ['entry' => $entry])
                <button class="button button-green button-wide" type="submit">Save changes</button>
            </form>
        </section>
        <form method="post" action="{{ route('wealth.destroy', $entry) }}" data-confirm="Delete this entry?">
            @csrf @method('DELETE')
            <button class="button button-danger-quiet" type="submit">Delete this entry</button>
        </form>
    </div>
@endsection
