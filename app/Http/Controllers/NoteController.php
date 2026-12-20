<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        return $this->workspace($request);
    }

    public function create(Request $request): View
    {
        $kind = array_key_exists((string) $request->query('kind'), Note::KINDS) ? $request->query('kind') : 'note';
        $note = new Note(['kind' => $kind, 'folder_id' => $this->ownFolderId($request, $request->query('folder'))]);

        if (in_array($kind, ['event', 'moment', 'experience', 'memory'], true)) {
            $note->happened_on = today();
        }

        return $this->workspace($request, $note);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $note = new Note;
        $note->user()->associate($request->user());

        return $this->save($request, $note, 'Saved to your diary.');
    }

    public function edit(Request $request, Note $note): View
    {
        $this->ensureOwns($note);
        $note->load(['photos', 'items']);

        return $this->workspace($request, $note);
    }

    public function update(Request $request, Note $note): RedirectResponse|JsonResponse
    {
        $this->ensureOwns($note);

        return $this->save($request, $note, 'Saved.');
    }

    public function pin(Request $request, Note $note): RedirectResponse
    {
        $this->ensureOwns($note);
        $note->update(['is_pinned' => ! $note->is_pinned]);

        return back()->with('status', $note->is_pinned ? 'Pinned to the top.' : 'Unpinned.');
    }

    public function destroy(Request $request, Note $note): RedirectResponse
    {
        $this->ensureOwns($note);
        $kind = $note->kind;

        Storage::disk('local')->delete($note->photos()->pluck('path')->all());
        $note->delete();

        return redirect()->route('notes.index', ['kind' => $kind])->with('status', 'Deleted.');
    }

    private function save(Request $request, Note $note, string $message): RedirectResponse|JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'kind' => ['required', Rule::in(array_keys(Note::KINDS))],
            'folder_id' => ['nullable', 'integer', Rule::exists('folders', 'id')->where('user_id', $user->id)],
            'title' => ['nullable', 'string', 'max:160'],
            'body' => ['nullable', 'string', 'max:60000'],
            'mood' => ['nullable', Rule::in(array_keys(Note::MOODS))],
            'place' => ['nullable', 'string', 'max:120'],
            'promised_to' => ['nullable', 'string', 'max:80'],
            'date' => ['nullable', 'date'],
            'progress' => ['nullable', 'integer', 'between:0,100'],
            'is_pinned' => ['nullable', 'boolean'],
            'completed' => ['nullable', 'boolean'],
            'items' => ['nullable', 'array', 'max:150'],
            'items.*.text' => ['nullable', 'string', 'max:200'],
            'items.*.done' => ['nullable', 'boolean'],
            'photos' => ['nullable', 'array', 'max:12'],
            'photos.*' => ['image', 'max:10240'],
        ], [
            'photos.*.image' => 'Photos must be pictures (JPG, PNG, WEBP or GIF).',
            'photos.*.max' => 'Each photo must be smaller than 10 MB.',
        ]);

        $usesDueDate = Note::kindUsesDueDate($validated['kind']);

        $note->fill([
            'kind' => $validated['kind'],
            'folder_id' => $validated['folder_id'] ?? null,
            'title' => $validated['title'] ?? null,
            'body' => $validated['body'] ?? null,
            'mood' => $validated['mood'] ?? null,
            'place' => $validated['place'] ?? null,
            'promised_to' => $validated['kind'] === 'promise' ? ($validated['promised_to'] ?? null) : null,
            'happened_on' => $usesDueDate ? null : ($validated['date'] ?? null),
            'due_on' => $usesDueDate ? ($validated['date'] ?? null) : null,
            'progress' => $validated['progress'] ?? $note->progress ?? 0,
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        $items = collect($validated['items'] ?? [])
            ->filter(fn (array $item) => filled($item['text'] ?? null))
            ->values();

        $justCompleted = DB::transaction(function () use ($note, $items, $request) {
            $wasCompleted = (bool) $note->completed_at;
            $usesItems = $note->usesChecklist() && $items->isNotEmpty();

            // A list with items is finished when every item is ticked; anything else is ticked by hand.
            $isCompleted = $usesItems
                ? $items->every(fn (array $item) => (bool) ($item['done'] ?? false))
                : $request->boolean('completed');

            $note->completed_at = $note->canBeCompleted() && $isCompleted ? ($note->completed_at ?? now()) : null;
            $note->save();

            if ($note->usesChecklist()) {
                $note->items()->delete();
                $note->items()->createMany($items->map(fn (array $item, int $position) => [
                    'text' => $item['text'],
                    'is_done' => (bool) ($item['done'] ?? false),
                    'position' => $position,
                ])->all());
            }

            foreach ($request->file('photos', []) as $photo) {
                $note->photos()->create(['path' => $photo->store('photos/'.$note->user_id, 'local')]);
            }

            return ! $wasCompleted && $note->completed_at !== null;
        });

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $note->id,
                'update_url' => route('notes.update', $note),
                'edit_url' => route('notes.edit', $note),
                'title' => $note->displayTitle(),
                'completed' => $note->completed_at !== null,
                'just_completed' => $justCompleted,
                'saved_at' => now()->format('H:i'),
            ]);
        }

        return redirect()
            ->route('notes.edit', $note)
            ->with('status', $justCompleted ? $this->celebration($note) : $message)
            ->with('celebrate', $justCompleted);
    }

    private function celebration(Note $note): string
    {
        return match ($note->kind) {
            'wish' => 'Your wish came true! 🌠',
            'goal' => 'Goal achieved! You did it! 🎉',
            'promise' => 'Promise kept! 🤝 You kept your word.',
            default => 'All done! Great work! 🎉',
        };
    }

    private function workspace(Request $request, ?Note $note = null): View
    {
        /** @var User $user */
        $user = $request->user();

        $kind = array_key_exists((string) $request->query('kind'), Note::KINDS) ? $request->query('kind') : null;
        $folderId = $this->ownFolderId($request, $request->query('folder'));
        $search = trim((string) $request->query('q'));
        $pinnedOnly = $request->boolean('pinned');

        // When you open a note, the list shows the section it belongs to.
        if ($note?->exists && ! $kind && ! $folderId && $search === '' && ! $pinnedOnly) {
            if ($note->folder_id) {
                $folderId = $note->folder_id;
            } else {
                $kind = $note->kind;
            }
        }

        $notes = $user->notes()
            ->with(['photos', 'items'])
            ->when($kind, fn ($query) => $query->where('kind', $kind))
            ->when($folderId, fn ($query) => $query->where('folder_id', $folderId))
            ->when($pinnedOnly, fn ($query) => $query->where('is_pinned', true))
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%")
                    ->orWhere('place', 'like', "%{$search}%")
                    ->orWhere('promised_to', 'like', "%{$search}%");
            }))
            ->orderByDesc('is_pinned')
            ->latest('updated_at')
            ->latest('id')
            ->limit(300)
            ->get();

        $folder = $folderId ? $user->folders()->find($folderId) : null;

        return view('notes.workspace', [
            'note' => $note,
            'notes' => $notes,
            'groups' => $this->groupNotes($notes),
            'kind' => $kind,
            'folder' => $folder,
            'search' => $search,
            'pinnedOnly' => $pinnedOnly,
            'listTitle' => $this->listTitle($kind, $folder, $search, $pinnedOnly),
            'counts' => $user->notes()->selectRaw('kind, count(*) as total')->groupBy('kind')->pluck('total', 'kind'),
            'pinnedCount' => $user->notes()->where('is_pinned', true)->count(),
            'folders' => $user->folders()->withCount('notes')->orderBy('name')->get(),
        ]);
    }

    /**
     * Group notes the way a phone notes app does: pinned, today, this week, then by month.
     *
     * @param  Collection<int, Note>  $notes
     * @return array<string, Collection<int, Note>>
     */
    private function groupNotes(Collection $notes): array
    {
        $groups = [];

        foreach ($notes as $note) {
            $updated = $note->updated_at ?? now();

            $label = match (true) {
                $note->is_pinned => '📌 Pinned',
                $updated->isToday() => 'Today',
                $updated->isYesterday() => 'Yesterday',
                $updated->greaterThan(now()->subDays(7)) => 'Previous 7 days',
                $updated->greaterThan(now()->subDays(30)) => 'Previous 30 days',
                default => $updated->format('F Y'),
            };

            $groups[$label] ??= new Collection;
            $groups[$label]->push($note);
        }

        return $groups;
    }

    private function listTitle(?string $kind, ?Folder $folder, string $search, bool $pinnedOnly): string
    {
        return match (true) {
            $search !== '' => 'Search: “'.$search.'”',
            $pinnedOnly => 'Pinned',
            $folder !== null => $folder->emoji.' '.$folder->name,
            $kind !== null => Note::KINDS[$kind]['emoji'].' '.Note::KINDS[$kind]['label'],
            default => '🗂️ All entries',
        };
    }

    private function ownFolderId(Request $request, mixed $folderId): ?int
    {
        if (! is_numeric($folderId)) {
            return null;
        }

        return $request->user()->folders()->whereKey((int) $folderId)->value('id');
    }
}
