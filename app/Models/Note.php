<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['folder_id', 'kind', 'title', 'body', 'mood', 'place', 'promised_to', 'happened_on', 'due_on', 'progress', 'is_pinned', 'completed_at'])]
class Note extends Model
{
    /**
     * The kinds of note, in the order they appear in the sidebar.
     * "date" is the label of the date field each kind uses, if any.
     *
     * @var array<string, array{label: string, single: string, emoji: string, color: string, date: ?string, prompt: string}>
     */
    public const KINDS = [
        'note' => ['label' => 'Notes', 'single' => 'Note', 'emoji' => '📝', 'color' => '#f5b800', 'date' => null, 'prompt' => 'Write anything on your mind…'],
        'event' => ['label' => 'Events', 'single' => 'Event', 'emoji' => '📅', 'color' => '#ff7a45', 'date' => 'Event date', 'prompt' => 'What is happening, who will be there?'],
        'moment' => ['label' => 'Unforgettable moments', 'single' => 'Unforgettable moment', 'emoji' => '✨', 'color' => '#e84393', 'date' => 'When it happened', 'prompt' => 'Describe the moment so you never forget it…'],
        'experience' => ['label' => 'New experiences', 'single' => 'New experience', 'emoji' => '🚀', 'color' => '#00b894', 'date' => 'When you tried it', 'prompt' => 'What did you try for the first time? How did it feel?'],
        'wish' => ['label' => 'Wishes', 'single' => 'Wish', 'emoji' => '🌠', 'color' => '#6c5ce7', 'date' => null, 'prompt' => 'I wish…'],
        'todo' => ['label' => 'To-do lists', 'single' => 'To-do list', 'emoji' => '✅', 'color' => '#0984e3', 'date' => 'Due by', 'prompt' => 'Extra details for this list…'],
        'goal' => ['label' => 'Goals', 'single' => 'Goal', 'emoji' => '🎯', 'color' => '#d63031', 'date' => 'Target date', 'prompt' => 'Why this goal matters to you…'],
        'promise' => ['label' => 'Promises', 'single' => 'Promise', 'emoji' => '🤝', 'color' => '#0d9488', 'date' => 'Keep it by', 'prompt' => 'What exactly did you promise, and why does it matter?'],
        'memory' => ['label' => 'Personal memories', 'single' => 'Personal memory', 'emoji' => '📸', 'color' => '#a0522d', 'date' => 'Date of the memory', 'prompt' => 'Tell the story behind this memory…'],
    ];

    public const MOODS = ['😄' => 'Happy', '🥰' => 'Loved', '😌' => 'Calm', '🤩' => 'Excited', '😢' => 'Sad', '😤' => 'Angry', '😴' => 'Tired', '🤔' => 'Thoughtful'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'happened_on' => 'date',
            'due_on' => 'date',
            'completed_at' => 'datetime',
            'is_pinned' => 'boolean',
            'progress' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Folder, $this> */
    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    /** @return HasMany<NotePhoto, $this> */
    public function photos(): HasMany
    {
        return $this->hasMany(NotePhoto::class)->oldest('id');
    }

    /** @return HasMany<ChecklistItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(ChecklistItem::class)->orderBy('position');
    }

    /**
     * @return array{label: string, single: string, emoji: string, color: string, date: ?string, prompt: string}
     */
    public function kindInfo(): array
    {
        return self::KINDS[$this->kind] ?? self::KINDS['note'];
    }

    public function usesChecklist(): bool
    {
        return in_array($this->kind, ['todo', 'goal'], true);
    }

    public function canBeCompleted(): bool
    {
        return in_array($this->kind, ['wish', 'goal', 'todo', 'promise'], true);
    }

    /**
     * Whether the entry's date is a deadline (stored in due_on) rather than when something happened.
     */
    public function usesDueDate(): bool
    {
        return self::kindUsesDueDate((string) $this->kind);
    }

    public static function kindUsesDueDate(string $kind): bool
    {
        return in_array($kind, ['todo', 'goal', 'promise'], true);
    }

    /**
     * A promise whose "keep it by" date has passed without being kept.
     */
    public function isOverdue(): bool
    {
        return $this->usesDueDate() && ! $this->completed_at && $this->due_on?->isPast() && ! $this->due_on->isToday();
    }

    public function displayTitle(): string
    {
        if (filled($this->title)) {
            return $this->title;
        }

        $firstLine = Str::of((string) $this->body)->trim()->before("\n")->limit(60)->toString();

        return $firstLine !== '' ? $firstLine : 'New '.Str::lower($this->kindInfo()['single']);
    }

    public function preview(): string
    {
        $text = filled($this->title) ? (string) $this->body : Str::of((string) $this->body)->after("\n")->toString();

        return Str::of($text)->squish()->limit(90)->toString();
    }

    /**
     * Goal progress comes from its checklist when it has one, otherwise from the slider.
     */
    public function progressPercent(): int
    {
        if ($this->completed_at) {
            return 100;
        }

        if ($this->relationLoaded('items') ? $this->items->isNotEmpty() : $this->items()->exists()) {
            $items = $this->items;

            return (int) round($items->where('is_done', true)->count() / $items->count() * 100);
        }

        return $this->progress ?? 0;
    }
}
