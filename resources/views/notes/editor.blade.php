@php
    $info = $note->kindInfo();
    $dateValue = optional($note->usesDueDate() ? $note->due_on : $note->happened_on)->format('Y-m-d');
    $items = old('items') ? collect(old('items'))->map(fn ($item) => (object) ['text' => $item['text'] ?? '', 'is_done' => (bool) ($item['done'] ?? false)]) : $note->items;
    $showsPlace = in_array($note->kind, ['event', 'moment', 'experience', 'memory'], true);
    $showsMood = in_array($note->kind, ['note', 'moment', 'experience', 'memory', 'event'], true);
    $completeLabel = match ($note->kind) { 'wish' => '🌟 This wish came true', 'goal' => '🏁 Goal achieved', 'promise' => '🤝 I kept this promise', default => '🏁 All done' };
@endphp

<div class="editor-toolbar">
    <a class="back-link" href="{{ route('notes.index', array_filter(['kind' => $note->folder_id ? null : $note->kind, 'folder' => $note->folder_id])) }}">‹ {{ $note->folder?->name ?? $info['label'] }}</a>
    <span class="save-state" data-save-state>{{ $note->exists ? 'Saved' : 'New' }}</span>
    <div class="toolbar-actions">
        <label class="pin-toggle" title="Pin to the top">
            <input type="checkbox" name="is_pinned" value="1" form="note-form" @checked(old('is_pinned', $note->is_pinned))>
            <span>📌</span>
        </label>
        @if ($note->exists)
            <button class="icon-button" type="submit" form="delete-note" title="Delete">🗑️</button>
        @endif
        <button class="button button-primary" type="submit" form="note-form">Done</button>
    </div>
</div>

<form id="note-form" class="editor" method="post" enctype="multipart/form-data"
      action="{{ $note->exists ? route('notes.update', $note) : route('notes.store') }}"
      data-autosave style="--kind: {{ $info['color'] }}">
    @csrf
    @if ($note->exists) @method('PUT') @endif

    <p class="editor-date">
        {{ $note->exists ? $note->updated_at->format('j F Y \a\t H:i') : now()->format('j F Y \a\t H:i') }}
    </p>

    <div class="editor-meta">
        <select name="kind" class="kind-select" aria-label="Type of entry" data-submit-on-change>
            @foreach (\App\Models\Note::KINDS as $key => $kindInfo)
                <option value="{{ $key }}" @selected(old('kind', $note->kind) === $key)>{{ $kindInfo['emoji'] }} {{ $kindInfo['single'] }}</option>
            @endforeach
        </select>
        <select name="folder_id" aria-label="Folder">
            <option value="">No folder</option>
            @foreach ($folders as $item)
                <option value="{{ $item->id }}" @selected((string) old('folder_id', $note->folder_id) === (string) $item->id)>{{ $item->emoji }} {{ $item->name }}</option>
            @endforeach
        </select>
        @if ($info['date'])
            <label class="meta-field">{{ $info['date'] }}
                <input type="date" name="date" value="{{ old('date', $dateValue) }}">
            </label>
        @endif
        @if ($note->kind === 'promise')
            <label class="meta-field">🤝 Promised to
                <input type="text" name="promised_to" value="{{ old('promised_to', $note->promised_to) }}" maxlength="80" placeholder="Myself, Mum…" list="promise-people">
            </label>
            <datalist id="promise-people">
                <option value="Myself"><option value="My family"><option value="My partner"><option value="My friend"><option value="God">
            </datalist>
        @endif
        @if ($showsPlace)
            <label class="meta-field">📍 Place
                <input type="text" name="place" value="{{ old('place', $note->place) }}" maxlength="120" placeholder="Where?">
            </label>
        @endif
    </div>

    @if ($note->isOverdue())
        <p class="overdue-banner">⏰ The date for this promise has passed. There's still time to keep it!</p>
    @endif

    <input class="title-input" type="text" name="title" value="{{ old('title', $note->title) }}" maxlength="160"
           placeholder="{{ match ($note->kind) { 'wish' => 'I wish…', 'promise' => 'I promise to…', default => 'Title' } }}" aria-label="Title" @if (! $note->exists) autofocus @endif>

    @if ($showsMood)
        <div class="mood-picker" role="radiogroup" aria-label="How did you feel?">
            <span class="mood-label">Mood</span>
            @foreach (\App\Models\Note::MOODS as $emoji => $label)
                <label class="mood" title="{{ $label }}">
                    <input type="radio" name="mood" value="{{ $emoji }}" @checked(old('mood', $note->mood) === $emoji)>
                    <span>{{ $emoji }}</span>
                </label>
            @endforeach
        </div>
    @endif

    @if ($note->usesChecklist())
        <div class="checklist-block">
            <p class="block-label">{{ $note->kind === 'goal' ? '🪜 Steps to reach it' : '☑️ Items' }}</p>
            <ul class="checklist" data-checklist data-next-index="{{ $items->count() }}">
                @foreach ($items as $index => $item)
                    <li class="check-item">
                        <input type="hidden" name="items[{{ $index }}][done]" value="0">
                        <input type="checkbox" name="items[{{ $index }}][done]" value="1" @checked($item->is_done) aria-label="Done">
                        <input type="text" name="items[{{ $index }}][text]" value="{{ $item->text }}" maxlength="200" aria-label="Item">
                        <button type="button" class="remove-item" data-remove-item aria-label="Remove">×</button>
                    </li>
                @endforeach
            </ul>
            <button type="button" class="add-item" data-add-item>＋ Add {{ $note->kind === 'goal' ? 'a step' : 'an item' }}</button>
        </div>
    @endif

    @if ($note->kind === 'goal')
        <div class="goal-progress" data-goal-progress>
            <p class="block-label">Progress <strong data-progress-value>{{ $note->progressPercent() }}%</strong></p>
            <input type="range" name="progress" min="0" max="100" step="5" value="{{ old('progress', $note->progress) }}"
                   @if ($note->items->isNotEmpty()) disabled title="Worked out from your steps" @endif data-progress-range>
            @if ($note->items->isNotEmpty())<p class="muted small">Worked out from the steps you have ticked.</p>@endif
        </div>
    @endif

    @if ($note->canBeCompleted() && ! ($note->usesChecklist() && $items->isNotEmpty()))
        <label class="complete-toggle">
            <input type="checkbox" name="completed" value="1" @checked(old('completed', (bool) $note->completed_at)) data-complete>
            <span>{{ $completeLabel }}</span>
        </label>
    @elseif ($note->completed_at)
        <p class="complete-banner">🎉 Completed {{ $note->completed_at->format('j M Y') }}</p>
    @endif

    <textarea class="body-input" name="body" placeholder="{{ $info['prompt'] }}" aria-label="Your words" data-autogrow>{{ old('body', $note->body) }}</textarea>

    <div class="photos-block">
        @if ($note->photos->isNotEmpty())
            <div class="photo-grid">
                @foreach ($note->photos as $photo)
                    <figure class="photo">
                        <a href="{{ route('photos.show', $photo) }}" data-lightbox><img src="{{ route('photos.show', $photo) }}" alt="Photo" loading="lazy"></a>
                        <button type="submit" form="delete-photo-{{ $photo->id }}" class="photo-remove" aria-label="Remove photo">×</button>
                    </figure>
                @endforeach
            </div>
        @endif
        <label class="photo-add">
            <input type="file" name="photos[]" accept="image/*" multiple data-photo-input>
            <span>📷 Add photos</span>
        </label>
    </div>
</form>

@if ($note->exists)
    <form id="delete-note" method="post" action="{{ route('notes.destroy', $note) }}" data-confirm="Delete this entry and its photos? This cannot be undone.">
        @csrf @method('DELETE')
    </form>
    @foreach ($note->photos as $photo)
        <form id="delete-photo-{{ $photo->id }}" method="post" action="{{ route('photos.destroy', $photo) }}" data-confirm="Remove this photo?">
            @csrf @method('DELETE')
        </form>
    @endforeach
@endif

<template id="check-item-template">
    <li class="check-item">
        <input type="hidden" name="items[__i__][done]" value="0">
        <input type="checkbox" name="items[__i__][done]" value="1" aria-label="Done">
        <input type="text" name="items[__i__][text]" value="" maxlength="200" aria-label="Item">
        <button type="button" class="remove-item" data-remove-item aria-label="Remove">×</button>
    </li>
</template>
