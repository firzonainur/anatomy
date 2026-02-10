<?php

namespace App\Http\Controllers;

use App\Models\AnatomyNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnatomyNoteController extends Controller
{
    public function index()
    {
        $notes = AnatomyNote::where('user_id', Auth::id())
            ->latest()
            ->get();
        
        return response()->json($notes);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'color' => 'nullable|string|in:cyan,purple,pink,orange,green,yellow',
        ]);

        $note = AnatomyNote::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => $request->content,
            'color' => $request->color ?? 'cyan',
        ]);

        return response()->json($note, 201);
    }

    public function update(Request $request, AnatomyNote $note)
    {
        // Check if user owns this note
        if ($note->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'color' => 'nullable|string|in:cyan,purple,pink,orange,green,yellow',
        ]);

        $note->update($request->only(['title', 'content', 'color']));

        return response()->json($note);
    }

    public function destroy(AnatomyNote $note)
    {
        // Check if user owns this note
        if ($note->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $note->delete();

        return response()->json(['message' => 'Note deleted successfully']);
    }
}
