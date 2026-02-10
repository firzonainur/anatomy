<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Edit Quiz: {{ $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Quiz Details -->
            <div class="bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg border border-white/5 p-6">
                <h3 class="text-lg font-medium text-white mb-4 border-b border-white/5 pb-2">Quiz Details</h3>
                <form action="{{ route('admin.quizzes.update', $quiz) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Title</label>
                            <input type="text" name="title" value="{{ $quiz->title }}" class="w-full bg-slate-900 border-white/10 rounded-lg text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Organ</label>
                            <input type="text" value="{{ $quiz->organ->name }}" disabled class="w-full bg-slate-900/50 border-white/10 rounded-lg text-slate-500 cursor-not-allowed">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300">Description</label>
                        <textarea name="description" rows="3" class="w-full bg-slate-900 border-white/10 rounded-lg text-white">{{ $quiz->description }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-lg font-bold transition-colors">
                            Update Details
                        </button>
                    </div>
                </form>
            </div>

            <!-- Questions List -->
            <div class="bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg border border-white/5 p-6">
                <h3 class="text-lg font-medium text-white mb-4 border-b border-white/5 pb-2">Questions ({{ $quiz->questions->count() }})</h3>
                
                <div class="space-y-4">
                    @foreach($quiz->questions as $index => $question)
                        <div class="bg-slate-900/50 p-4 rounded-lg border border-white/5 flex justify-between items-start group">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="bg-slate-800 text-slate-400 text-xs px-2 py-1 rounded">Q{{ $index + 1 }}</span>
                                    <h4 class="text-white font-medium">{{ $question->question }}</h4>
                                </div>
                                <div class="pl-8 space-y-1">
                                    @foreach($question->options as $key => $option)
                                        <div class="flex items-center gap-2 {{ $key == $question->correct_answer ? 'text-green-400' : 'text-slate-500' }}">
                                            @if($key == $question->correct_answer)
                                                <i data-lucide="check-circle" class="w-3 h-3"></i>
                                            @else
                                                <div class="w-3 h-3 border border-slate-600 rounded-full"></div>
                                            @endif
                                            <span class="text-sm">{{ $option }}</span>
                                        </div>
                                    @endforeach
                                    <p class="text-slate-500 text-xs mt-2 italic">Explanation: {{ $question->explanation }}</p>
                                </div>
                            </div>
                            
                            <form action="{{ route('admin.questions.destroy', $question) }}" method="POST" onsubmit="return confirm('Delete this question?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-400 p-2 rounded hover:bg-white/5 transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Add New Question -->
            <div class="bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg border border-white/5 p-6" x-data="{ correct: 0 }">
                <h3 class="text-lg font-medium text-white mb-4 border-b border-white/5 pb-2">Add New Question</h3>
                
                <form action="{{ route('admin.quizzes.questions.store', $quiz) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Question Text</label>
                        <input type="text" name="question" required class="w-full bg-slate-900 border-white/10 rounded-lg text-white" placeholder="Enter the question here...">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @for($i = 0; $i < 4; $i++)
                            <div class="flex items-center gap-2">
                                <input type="radio" name="correct_answer" value="{{ $i }}" :checked="correct == {{ $i }}" @click="correct = {{ $i }}" class="bg-slate-900 border-white/10 text-cyan-600 focus:ring-cyan-500">
                                <input type="text" name="options[]" required class="flex-1 bg-slate-900 border-white/10 rounded-lg text-white text-sm" placeholder="Option {{ $i + 1 }}">
                            </div>
                        @endfor
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Explanation (Optional)</label>
                        <textarea name="explanation" rows="2" class="w-full bg-slate-900 border-white/10 rounded-lg text-white" placeholder="Explain why the answer is correct..."></textarea>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-500 text-white font-bold rounded-lg shadow-lg flex items-center gap-2 transition-colors">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i> Add Question
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
