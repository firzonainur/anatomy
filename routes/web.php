<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/anatomy-simulation', function () {
    return view('anatomy_simulation');
})->name('anatomy.simulation');

Route::get('/dashboard', function () {
    $user = auth()->user();
    $totalOrgans = \App\Models\Organ::count();
    $completedOrgans = $user->userProgress()->where('completed', true)->count();
    $overallProgress = $totalOrgans > 0 ? round(($completedOrgans / $totalOrgans) * 100) : 0;
    
    $recentProgress = $user->userProgress()
        ->with(['organ.system'])
        ->orderBy('last_viewed_at', 'desc')
        ->take(5)
        ->get();

    // Chart Data: Progress per System
    $systems = \App\Models\AnatomySystem::withCount('organs')->get();
    $systemLabels = [];
    $systemData = [];

    foreach ($systems as $sys) {
        $systemLabels[] = $sys->name;
        // Count completed organs for this system for this user
        $completedCount = $user->userProgress()
            ->whereHas('organ', function($q) use ($sys) {
                $q->where('system_id', $sys->id);
            })
            ->where('completed', true)
            ->count();
        
        $percentage = ($sys->organs_count > 0) ? round(($completedCount / $sys->organs_count) * 100) : 0;
        $systemData[] = $percentage;
    }

    return view('dashboard', compact('overallProgress', 'recentProgress', 'completedOrgans', 'totalOrgans', 'systemLabels', 'systemData'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Progress Tracking
    Route::post('/progress/update', [App\Http\Controllers\ProgressController::class, 'update'])->name('progress.update');

    // Anatomy Notes
    Route::get('/anatomy-notes', [App\Http\Controllers\AnatomyNoteController::class, 'index'])->name('anatomy.notes.index');
    Route::post('/anatomy-notes', [App\Http\Controllers\AnatomyNoteController::class, 'store'])->name('anatomy.notes.store');
    Route::put('/anatomy-notes/{note}', [App\Http\Controllers\AnatomyNoteController::class, 'update'])->name('anatomy.notes.update');
    Route::delete('/anatomy-notes/{note}', [App\Http\Controllers\AnatomyNoteController::class, 'destroy'])->name('anatomy.notes.destroy');

    // Anatomy Tasks
    Route::get('/anatomy-tasks', [App\Http\Controllers\AnatomyTaskController::class, 'index'])->name('anatomy.tasks.index');
    Route::post('/anatomy-tasks', [App\Http\Controllers\AnatomyTaskController::class, 'store'])->name('anatomy.tasks.store');
    Route::put('/anatomy-tasks/{task}', [App\Http\Controllers\AnatomyTaskController::class, 'update'])->name('anatomy.tasks.update');
    Route::patch('/anatomy-tasks/{task}/toggle', [App\Http\Controllers\AnatomyTaskController::class, 'toggleComplete'])->name('anatomy.tasks.toggle');
    Route::delete('/anatomy-tasks/{task}', [App\Http\Controllers\AnatomyTaskController::class, 'destroy'])->name('anatomy.tasks.destroy');

    // Anatomy Subtasks
    Route::post('/anatomy-tasks/{task}/subtasks', [App\Http\Controllers\AnatomySubtaskController::class, 'store'])->name('anatomy.subtasks.store');
    Route::patch('/anatomy-subtasks/{subtask}/toggle', [App\Http\Controllers\AnatomySubtaskController::class, 'toggleComplete'])->name('anatomy.subtasks.toggle');
    Route::delete('/anatomy-subtasks/{subtask}', [App\Http\Controllers\AnatomySubtaskController::class, 'destroy'])->name('anatomy.subtasks.destroy');

    // AI Chat
    Route::post('/ai-chat', [App\Http\Controllers\AIChatController::class, 'chat'])->name('ai.chat');

    // Quizzes
    Route::get('/atlas/{organ:slug}/quiz', [App\Http\Controllers\QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/submit', [App\Http\Controllers\QuizController::class, 'submit'])->name('quizzes.submit');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/', [App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');
        
        // Systems
        Route::get('/systems', [App\Http\Controllers\AdminController::class, 'listSystems'])->name('systems.index');
        Route::get('/systems/create', [App\Http\Controllers\AdminController::class, 'createSystem'])->name('systems.create');
        Route::post('/systems', [App\Http\Controllers\AdminController::class, 'storeSystem'])->name('systems.store');
        Route::get('/systems/{system}/edit', [App\Http\Controllers\AdminController::class, 'editSystem'])->name('systems.edit');
        Route::put('/systems/{system}', [App\Http\Controllers\AdminController::class, 'updateSystem'])->name('systems.update');
        Route::delete('/systems/{system}', [App\Http\Controllers\AdminController::class, 'destroySystem'])->name('systems.destroy');
        
        // Organs
        Route::get('/organs', [App\Http\Controllers\AdminController::class, 'listOrgans'])->name('organs.index');
        Route::get('/organs/create', [App\Http\Controllers\AdminController::class, 'createOrgan'])->name('organs.create');
        Route::post('/organs', [App\Http\Controllers\AdminController::class, 'storeOrgan'])->name('organs.store');
        Route::get('/organs/{organ}/edit', [App\Http\Controllers\AdminController::class, 'editOrgan'])->name('organs.edit');
        Route::put('/organs/{organ}', [App\Http\Controllers\AdminController::class, 'updateOrgan'])->name('organs.update');
        Route::delete('/organs/{organ}', [App\Http\Controllers\AdminController::class, 'destroyOrgan'])->name('organs.destroy');

        // Quizzes
        Route::get('/quizzes', [App\Http\Controllers\AdminQuizController::class, 'index'])->name('quizzes.index');
        Route::get('/quizzes/create', [App\Http\Controllers\AdminQuizController::class, 'create'])->name('quizzes.create');
        Route::post('/quizzes', [App\Http\Controllers\AdminQuizController::class, 'store'])->name('quizzes.store');
        Route::get('/quizzes/{quiz}/edit', [App\Http\Controllers\AdminQuizController::class, 'edit'])->name('quizzes.edit');
        Route::put('/quizzes/{quiz}', [App\Http\Controllers\AdminQuizController::class, 'update'])->name('quizzes.update');
        Route::delete('/quizzes/{quiz}', [App\Http\Controllers\AdminQuizController::class, 'destroy'])->name('quizzes.destroy');
        
        // Questions
        Route::post('/quizzes/{quiz}/questions', [App\Http\Controllers\AdminQuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
        Route::delete('/questions/{question}', [App\Http\Controllers\AdminQuizController::class, 'destroyQuestion'])->name('questions.destroy');
    });
});

// Public Atlas Routes
Route::get('/atlas', [App\Http\Controllers\AtlasController::class, 'index'])->name('atlas.index');
Route::get('/atlas/{system}/{organ?}', [App\Http\Controllers\AtlasController::class, 'show'])->name('atlas.show');

require __DIR__.'/auth.php';
