<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FolderController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $folder = $request->user()->folders()->create($this->validated($request));

        return redirect()->route('notes.index', ['folder' => $folder->id])->with('status', 'Folder created.');
    }

    public function update(Request $request, Folder $folder): RedirectResponse
    {
        $this->ensureOwns($folder);
        $folder->update($this->validated($request));

        return redirect()->route('notes.index', ['folder' => $folder->id])->with('status', 'Folder renamed.');
    }

    public function destroy(Folder $folder): RedirectResponse
    {
        $this->ensureOwns($folder);

        // The notes stay; they just leave the folder.
        $folder->notes()->update(['folder_id' => null]);
        $folder->delete();

        return redirect()->route('notes.index')->with('status', 'Folder deleted. Its notes are still in your diary.');
    }

    /**
     * @return array{name: string, emoji: string}
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'emoji' => ['nullable', 'string', 'max:16'],
        ]);

        return ['name' => $validated['name'], 'emoji' => filled($validated['emoji'] ?? null) ? $validated['emoji'] : '📁'];
    }
}
