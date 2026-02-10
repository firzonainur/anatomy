<?php

namespace App\Http\Controllers;

use App\Models\AnatomySubtask;
use App\Models\AnatomyTask;
use Illuminate\Http\Request;

class AnatomySubtaskController extends Controller
{
    public function store(Request $request, AnatomyTask $task)
    {
        // Verify task belongs to user
        if ($task->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'subtask' => 'required|string|max:500',
        ]);

        $subtask = $task->subtasks()->create([
            'subtask' => $request->subtask,
            'completed' => false,
            'order' => $task->subtasks()->count(),
        ]);

        return response()->json($subtask, 201);
    }

    public function toggleComplete(AnatomySubtask $subtask)
    {
        // Verify subtask's task belongs to user
        if ($subtask->task->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $subtask->completed = !$subtask->completed;
        $subtask->save();

        return response()->json($subtask);
    }

    public function destroy(AnatomySubtask $subtask)
    {
        // Verify subtask's task belongs to user
        if ($subtask->task->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $subtask->delete();

        return response()->json(['message' => 'Subtask deleted successfully']);
    }
}
