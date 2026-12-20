@php($info = $entry->kindInfo())
<a class="note-row {{ $active ? 'active' : '' }} {{ $entry->completed_at ? 'is-done' : '' }}" href="{{ route('notes.edit', $entry) }}" style="--kind: {{ $info['color'] }}">
    <span class="note-row-text">
        <strong>{{ $entry->displayTitle() }}</strong>
        <span class="note-row-meta">
            <time>{{ $entry->updated_at?->isToday() ? $entry->updated_at->format('H:i') : $entry->updated_at?->format('d/m/Y') }}</time>
            {{ $entry->preview() ?: ($entry->usesChecklist() && $entry->items->isNotEmpty() ? $entry->items->where('is_done', true)->count().' of '.$entry->items->count().' done' : 'No additional text') }}
        </span>
        <span class="note-row-tags">
            <span class="tag" style="--kind: {{ $info['color'] }}">{{ $info['emoji'] }} {{ $info['single'] }}</span>
            @if ($entry->mood)<span class="tag-plain">{{ $entry->mood }}</span>@endif
            @if ($entry->promised_to)<span class="tag-plain">🤝 To {{ $entry->promised_to }}</span>@endif
            @if ($entry->completed_at)<span class="tag-plain">{{ match ($entry->kind) { 'wish' => '🌟 Came true', 'promise' => '✅ Kept', default => '🏁 Done' } }}</span>@endif
            @if ($entry->isOverdue())<span class="tag-overdue">⏰ Overdue</span>@endif
            @if ($entry->photos->isNotEmpty())<span class="tag-plain">📷 {{ $entry->photos->count() }}</span>@endif
        </span>
    </span>
    @if ($entry->photos->isNotEmpty())
        <img class="note-row-thumb" src="{{ route('photos.show', $entry->photos->first()) }}" alt="" loading="lazy">
    @endif
</a>
