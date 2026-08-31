<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\NoteReaction;
use App\Models\User;
use App\Notifications\NoteReacted;
use Illuminate\Http\Request;

class NoteReactionController extends Controller
{
    public function toggle(Request $request, Note $note)
    {
        $this->authorize('react', $note);

        $validated = $request->validate([
            'emoji' => 'required|string|max:10',
        ]);

        $existing = NoteReaction::where('note_id', $note->id)
            ->where('user_id', auth()->id())
            ->where('emoji', $validated['emoji'])
            ->first();

        if ($existing) {
            $existing->delete();
            $reacted = false;
        } else {
            NoteReaction::create([
                'note_id' => $note->id,
                'user_id' => auth()->id(),
                'emoji'   => $validated['emoji'],
            ]);
            $reacted = true;

            if ($note->user_id !== auth()->id()) {
                $author = User::find($note->user_id);

                if ($author) {
                    $author->notify(new NoteReacted(
                        $note,
                        $validated['emoji'],
                        auth()->user()->name
                    ));
                }
            }
        }

        $counts = $note->reactions()
            ->selectRaw('emoji, count(*) as count')
            ->groupBy('emoji')
            ->pluck('count', 'emoji');

        return response()->json([
            'reacted' => $reacted,
            'counts'  => $counts,
        ]);
    }
}