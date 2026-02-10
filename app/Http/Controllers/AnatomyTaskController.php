<?php

namespace App\Http\Controllers;

use App\Models\AnatomyTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnatomyTaskController extends Controller
{
    public function index()
    {
        $tasks = AnatomyTask::where('user_id', Auth::id())
            ->with('subtasks')
            ->latest()
            ->get();
        
        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $request->validate([
            'task' => 'required|string|max:255',
            'due_date' => 'nullable|date',
        ]);

        $task = AnatomyTask::create([
            'user_id' => Auth::id(),
            'task' => $request->task,
            'due_date' => $request->due_date,
            'completed' => false,
        ]);

        return response()->json($task, 201);
    }

    public function update(Request $request, AnatomyTask $task)
    {
        // Check if user owns this task
        if ($task->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'task' => 'sometimes|required|string|max:255',
            'completed' => 'sometimes|boolean',
            'due_date' => 'nullable|date',
        ]);

        $task->update($request->only(['task', 'completed', 'due_date']));

        return response()->json($task);
    }

    public function toggleComplete(AnatomyTask $task)
    {
        // Check if user owns this task
        if ($task->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $task->update(['completed' => !$task->completed]);

        return response()->json($task);
    }

    public function destroy(AnatomyTask $task)
    {
        // Check if user owns this task
        if ($task->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}
