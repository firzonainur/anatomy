<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'organ_id' => 'required|exists:organs,id',
            'completed' => 'nullable|boolean',
            'completion_percentage' => 'nullable|integer|min:0|max:100',
        ]);

        $progress = \App\Models\UserProgress::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'organ_id' => $validated['organ_id'],
            ],
            [
                'last_viewed_at' => now(),
            ]
        );

        if ($request->has('completed')) {
            $progress->completed = $validated['completed'];
            if ($validated['completed']) {
                $progress->completion_percentage = 100;
            }
        }

        if ($request->has('completion_percentage')) {
            $progress->completion_percentage = $validated['completion_percentage'];
            if ($progress->completion_percentage == 100) {
                $progress->completed = true;
            }
        }

        $progress->save();

        return response()->json([
            'success' => true,
            'progress' => $progress
        ]);
    }
}
