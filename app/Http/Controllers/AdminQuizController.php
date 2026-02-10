<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminQuizController extends Controller
{
    public function index()
    {
        $quizzes = \App\Models\Quiz::with('organ.system')->get();
        return view('admin.quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        $organs = \App\Models\Organ::with('system')->get();
        return view('admin.quizzes.create', compact('organs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organ_id' => 'required|exists:organs,id|unique:quizzes,organ_id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        \App\Models\Quiz::create($validated);

        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz created successfully.');
    }

    public function edit(\App\Models\Quiz $quiz)
    {
        $quiz->load('questions');
        return view('admin.quizzes.edit', compact('quiz'));
    }

    public function update(Request $request, \App\Models\Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $quiz->update($validated);

        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz updated successfully.');
    }

    public function storeQuestion(Request $request, \App\Models\Quiz $quiz)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'options' => 'required|array|min:2',
            'correct_answer' => 'required|integer',
            'explanation' => 'nullable|string',
        ]);

        $quiz->questions()->create([
            'question' => $validated['question'],
            'options' => $validated['options'], // Model casts to array, so passing array is correct
            'correct_answer' => $validated['correct_answer'],
            'explanation' => $validated['explanation'],
        ]);

        return back()->with('success', 'Question added successfully.');
    }

    public function destroy(\App\Models\Quiz $quiz)
    {
        $quiz->delete();
        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz deleted successfully.');
    }

    public function destroyQuestion(\App\Models\Question $question)
    {
        $question->delete();
        return back()->with('success', 'Question deleted successfully.');
    }
}
