<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function show(\App\Models\Organ $organ)
    {
        $quiz = $organ->quiz()->with('questions')->first();

        if (!$quiz) {
            abort(404, 'No quiz available for this organ.');
        }

        return view('quizzes.show', compact('organ', 'quiz'));
    }

    public function submit(Request $request, \App\Models\Quiz $quiz)
    {
        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required|integer',
        ]);

        $score = 0;
        $total = $quiz->questions()->count();
        $results = []; // Detailed results

        foreach ($quiz->questions as $question) {
            $userAnswer = isset($validated['answers'][$question->id]) ? $validated['answers'][$question->id] : null;
            $isCorrect = $userAnswer == $question->correct_answer;
            
            if ($isCorrect) {
                $score++;
            }

            $results[$question->id] = [
                'correct' => $isCorrect,
                'correct_answer' => $question->correct_answer,
                'explanation' => $question->explanation,
                'question_text' => $question->question,
            ];
        }

        $percentage = ($total > 0) ? round(($score / $total) * 100) : 0;
        
        // Save Progress
        $user = auth()->user();
        $organId = $quiz->organ_id;
        
        $progress = $user->userProgress()->firstOrNew(['organ_id' => $organId]);
        
        // Only update if new score is higher
        if ($percentage > $progress->completion_percentage) {
            $progress->completion_percentage = $percentage;
        }
        
        // Mark as completed if score >= 70%
        if ($percentage >= 70) {
            $progress->completed = true;
        }
        
        $progress->last_viewed_at = now();
        $progress->save();

        return response()->json([
            'score' => $score,
            'total' => $total,
            'percentage' => $percentage,
            'results' => $results,
            'passed' => $percentage >= 70,
            'previous_best' => $progress->completion_percentage
        ]);
    }
}
