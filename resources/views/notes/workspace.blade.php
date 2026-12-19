@extends('layouts.app')

@section('title', $note ? ($note->exists ? $note->displayTitle() : 'New '.Str::lower($note->kindInfo()['single'])) : strip_tags($listTitle))
@section('main-class', 'workspace')
@section('body-class', $note ? 'pane-editor' : 'pane-list')

@section('content')
    @php($user = auth()->user())

    {{-- Folders and sections --}}
    <aside class="sidebar" aria-label="Sections">
        <a class="side-link {{ ! $kind && ! $folder && ! $pinnedOnly && $search === '' ? 'active' : '' }}" href="{{ route('notes.index') }}">
            <span>🗂️</span> All entries <em>{{ $counts->sum() }}</em>
        </a>
        <a class="side-link {{ $pinnedOnly ? 'active' : '' }}" href="{{ route('notes.index', ['pinned' => 1]) }}">
            <span>📌</span> Pinned <em>{{ $pinnedCount }}</em>
        </a>

        <p class="side-heading">My diary</p>
        @foreach (\App\Models\Note::KINDS as $key => $info)
            <a class="side-link {{ $kind === $key ? 'active' : '' }}" href="{{ route('notes.index', ['kind' => $key]) }}" style="--kind: {{ $info['color'] }}">
                <span>{{ $info['emoji'] }}</span> {{ $info['label'] }} <em>{{ $counts[$key] ?? 0 }}</em>
            </a>
        @endforeach

        <p class="side-heading">Just for you</p>
        @if ($user->isFemale())
            <a class="side-link" href="{{ route('cycle.index') }}"><span>🌸</span> My cycle</a>
        @else
            <a class="side-link" href="{{ route('wealth.index') }}"><span>💰</span> Wealth history</a>
        @endif

        <p class="side-heading">My folders</p>
        @foreach ($folders as $item)
            <a class="side-link {{ $folder?->id === $item->id ? 'active' : '' }}" href="{{ route('notes.index', ['folder' => $item->id]) }}">
                <span>{{ $item->emoji }}</span> {{ $item->name }} <em>{{ $item->notes_count }}</em>
            </a>
        @endforeach
        <details class="new-folder">
            <summary>＋ New folder</summary>
            <form method="post" action="{{ route('folders.store') }}" class="folder-form">
                @csrf
                <input type="text" name="emoji" value="📁" maxlength="16" class="emoji-input" aria-label="Folder emoji" data-emoji-input>
                <input type="text" name="name" placeholder="Folder name" maxlength="60" required aria-label="Folder name">
                <button class="button button-primary" type="submit">Add</button>
            </form>
        </details>
    </aside>

    {{-- List of entries --}}
    <section class="note-list" aria-label="Entries">
        <div class="list-head">
            <h1>{{ $listTitle }}</h1>
            <a class="button button-primary button-round" href="{{ route('notes.create', array_filter(['kind' => $kind ?? 'note', 'folder' => $folder?->id])) }}" aria-label="New entry">＋</a>
        </div>
        <p class="muted small list-count">{{ $notes->count() }} {{ Str::plural('entry', $notes->count()) }}</p>

        <div class="kind-chips" aria-label="Sections">
            <a class="{{ ! $kind && ! $folder ? 'active' : '' }}" href="{{ route('notes.index') }}">All</a>
            @foreach (\App\Models\Note::KINDS as $key => $info)
                <a class="{{ $kind === $key ? 'active' : '' }}" href="{{ route('notes.index', ['kind' => $key]) }}">{{ $info['emoji'] }} {{ $info['label'] }}</a>
            @endforeach
            @foreach ($folders as $item)
                <a class="{{ $folder?->id === $item->id ? 'active' : '' }}" href="{{ route('notes.index', ['folder' => $item->id]) }}">{{ $item->emoji }} {{ $item->name }}</a>
            @endforeach
        </div>

        @if ($folder)
            <details class="folder-tools">
                <summary>Folder options</summary>
                <form method="post" action="{{ route('folders.update', $folder) }}" class="folder-form">
                    @csrf @method('PUT')
                    <input type="text" name="emoji" value="{{ $folder->emoji }}" maxlength="16" class="emoji-input" aria-label="Folder emoji">
                    <input type="text" name="name" value="{{ $folder->name }}" maxlength="60" required aria-label="Folder name">
                    <button class="button button-quiet" type="submit">Rename</button>
                </form>
                <form method="post" action="{{ route('folders.destroy', $folder) }}" data-confirm="Delete this folder? The entries inside will stay in your diary.">
                    @csrf @method('DELETE')
                    <button class="button button-danger-quiet" type="submit">Delete folder</button>
                </form>
            </details>
        @endif

        @forelse ($groups as $label => $group)
            <h2 class="group-label">{{ $label }}</h2>
            <div class="note-group">
                @foreach ($group as $entry)
                    @include('notes.row', ['entry' => $entry, 'active' => $note?->id === $entry->id])
                @endforeach
            </div>
        @empty
            <div class="empty">
                <span>{{ $kind ? \App\Models\Note::KINDS[$kind]['emoji'] : '📔' }}</span>
                <p>{{ $search !== '' ? 'Nothing matches your search.' : 'Nothing here yet.' }}</p>
                <a class="button button-primary" href="{{ route('notes.create', array_filter(['kind' => $kind ?? 'note', 'folder' => $folder?->id])) }}">＋ Write one now</a>
            </div>
        @endforelse
    </section>

    {{-- Editor --}}
    <section class="editor-pane" aria-label="Editor">
        @if ($note)
            @include('notes.editor', ['note' => $note])
        @else
            <div class="editor-empty">
                <span>📝</span>
                <p>Choose an entry, or start a new one.</p>
                <div class="quick-new">
                    @foreach (\App\Models\Note::KINDS as $key => $info)
                        <a href="{{ route('notes.create', ['kind' => $key]) }}" style="--kind: {{ $info['color'] }}">{{ $info['emoji'] }} {{ $info['single'] }}</a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
