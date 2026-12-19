@extends('layouts.app')

@section('title', 'Edit period')
@section('body-class', 'theme-cycle')

@section('content')
    <div class="narrow">
        <a class="back-link" href="{{ route('cycle.index') }}">‹ My cycle</a>
        <h1>Edit period</h1>
        <section class="card">
            <form method="post" action="{{ route('cycle.update', $log) }}" class="form-stack">
                @csrf @method('PUT')
                @include('cycle.form', ['log' => $log])
                <button class="button button-pink button-wide" type="submit">Save changes</button>
            </form>
        </section>
        <form method="post" action="{{ route('cycle.destroy', $log) }}" data-confirm="Delete this period?">
            @csrf @method('DELETE')
            <button class="button button-danger-quiet" type="submit">Delete this period</button>
        </form>
    </div>
@endsection
