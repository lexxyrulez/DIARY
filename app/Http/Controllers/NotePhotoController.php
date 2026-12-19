<?php

namespace App\Http\Controllers;

use App\Models\NotePhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Photos are kept outside the public folder and only shown to their owner.
 */
class NotePhotoController extends Controller
{
    public function show(NotePhoto $photo): StreamedResponse
    {
        $this->ensureOwns($photo->note);

        abort_unless(Storage::disk('local')->exists($photo->path), 404);

        return Storage::disk('local')->response($photo->path, null, [
            'Cache-Control' => 'private, max-age=604800',
        ]);
    }

    public function destroy(NotePhoto $photo): RedirectResponse
    {
        $note = $photo->note;
        $this->ensureOwns($note);

        Storage::disk('local')->delete($photo->path);
        $photo->delete();
        $note->touch();

        return redirect()->route('notes.edit', $note)->with('status', 'Photo removed.');
    }
}
