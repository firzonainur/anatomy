<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ $quiz->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg border border-white/5 p-8" x-data="quizApp()">
                
                <!-- Quiz Header -->
                <div class="mb-8 border-b border-white/5 pb-6">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="px-3 py-1 rounded-full bg-cyan-900/50 text-cyan-400 text-xs font-bold uppercase tracking-wider">{{ $organ->name }}</span>
                        <span class="text-slate-400 text-sm">{{ $quiz->questions->count() }} Questions</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">{{ $quiz->title }}</h3>
                    <p class="text-slate-400">{{ $quiz->description }}</p>
                </div>

                <!-- Taking Quiz State -->
                <div x-show="!submitted">
                    <form @submit.prevent="submitQuiz">
                        @foreach($quiz->questions as $index => $question)
                            <div class="mb-8 p-6 rounded-xl bg-slate-900/50 border border-white/5">
                                <h4 class="text-lg font-medium text-white mb-4"><span class="text-cyan-500 mr-2">{{ $index + 1 }}.</span> {{ $question->question }}</h4>
                                
                                <div class="space-y-3">
                                    @php $options = is_string($question->options) ? json_decode($question->options) : $question->options; @endphp
                                    @foreach($options as $optIndex => $option)
                                        <label class="flex items-center p-4 rounded-lg border border-white/5 cursor-pointer transition-all hover:bg-slate-800" 
                                            :class="answers[{{ $question->id }}] == {{ $optIndex }} ? 'border-cyan-500 bg-cyan-900/20' : 'border-white/5'">
                                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $optIndex }}" class="hidden" x-model.number="answers[{{ $question->id }}]">
                                            <div class="w-5 h-5 rounded-full border-2 mr-4 flex items-center justify-center flex-shrink-0"
                                                :class="answers[{{ $question->id }}] == {{ $optIndex }} ? 'border-cyan-500' : 'border-slate-500'">
                                                <div class="w-2.5 h-2.5 rounded-full bg-cyan-500" x-show="answers[{{ $question->id }}] == {{ $optIndex }}"></div>
                                            </div>
                                            <span class="text-slate-300" :class="answers[{{ $question->id }}] == {{ $optIndex }} ? 'text-white' : ''">{{ $option }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-cyan-600 hover:bg-cyan-500 text-white rounded-lg font-bold shadow-lg transition-all flex items-center gap-2">
                                <span x-show="!submitting">Submit Answers</span>
                                <span x-show="submitting">Submitting...</span>
                                <i data-lucide="send" class="w-4 h-4" x-show="!submitting"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Results State -->
                <div x-show="submitted" style="display: none;" class="text-center">
                    
                    <div class="mb-8 relative inline-block">
                        <svg class="w-40 h-40 transform -rotate-90">
                            <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="10" fill="transparent" class="text-slate-700" />
                            <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="10" fill="transparent" 
                                :class="scorePercentage >= 70 ? 'text-green-500' : (scorePercentage >= 40 ? 'text-yellow-500' : 'text-red-500')"
                                :stroke-dasharray="circumference" 
                                :stroke-dashoffset="circumference - (scorePercentage / 100) * circumference" 
                                class="transition-all duration-1000 ease-out" />
                        </svg>
                        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                            <span class="text-3xl font-bold text-white" x-text="scorePercentage + '%'"></span>
                        </div>
                    </div>

                    <h3 class="text-2xl font-bold text-white mb-2" x-text="scorePercentage >= 70 ? 'Excellent Job!' : 'Keep Practicing!'"></h3>
                    <p class="text-slate-400 mb-8">You scored <span x-text="score"></span> out of <span x-text="total"></span></p>

                    <div class="space-y-6 text-left mb-10">
                         <template x-for="(result, qId) in results" :key="qId">
                            <div class="p-4 rounded-lg border" :class="result.correct ? 'bg-green-900/20 border-green-500/30' : 'bg-red-900/20 border-red-500/30'">
                                <div class="mb-2">
                                    <h5 class="text-white font-medium mb-1" x-text="result.question_text"></h5>
                                </div>
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0" :class="result.correct ? 'bg-green-500 text-white' : 'bg-red-500 text-white'">
                                        <i :data-lucide="result.correct ? 'check' : 'x'" class="w-4 h-4"></i>
                                    </div>
                                    <span class="font-medium" :class="result.correct ? 'text-green-400' : 'text-red-400'" x-text="result.correct ? 'Correct' : 'Incorrect'"></span>
                                </div>
                                <p class="text-slate-300 text-sm ml-9" x-text="result.explanation"></p>
                            </div>
                         </template>
                    </div>

                    <div class="flex justify-center gap-4">
                        <button @click="location.reload()" class="px-6 py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-lg font-medium transition-colors">
                            Try Again
                        </button>
                        <a href="{{ route('atlas.show', ['system' => $organ->system->slug, 'organ' => $organ->slug]) }}" class="px-6 py-3 bg-cyan-600 hover:bg-cyan-500 text-white rounded-lg font-bold shadow-lg transition-colors">
                            Back to Atlas
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <script>
        function quizApp() {
            return {
                answers: {},
                submitted: false,
                submitting: false,
                score: 0,
                total: 0,
                scorePercentage: 0,
                results: {},
                circumference: 2 * Math.PI * 70,

                submitQuiz() {
                    this.submitting = true;
                    // Check if all questions are answered
                    const questionCount = {{ $quiz->questions->count() }};
                    if (Object.keys(this.answers).length < questionCount) {
                        alert('Please answer all questions before submitting.');
                        this.submitting = false;
                        return;
                    }

                    fetch('{{ route('quizzes.submit', $quiz->id) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ answers: this.answers })
                    })
                    .then(response => response.json())
                    .then(data => {
                        this.score = data.score;
                        this.total = data.total;
                        this.scorePercentage = data.percentage;
                        this.results = data.results;
                        this.submitted = true;
                        this.submitting = false;
                        this.$nextTick(() => {
                            lucide.createIcons();
                        });
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        this.submitting = false;
                        alert('Something went wrong. Please try again.');
                    });
                }
            }
        }
    </script>
</x-app-layout>
