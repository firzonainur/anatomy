<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Create New Quiz') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-800 overflow-hidden shadow-xl sm:rounded-lg border border-white/5 p-8">
                
                <form action="{{ route('admin.quizzes.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label for="organ_id" class="block text-sm font-medium text-slate-300 mb-2">Select Organ</label>
                        <select name="organ_id" id="organ_id" class="w-full bg-slate-900 border-white/10 rounded-lg text-white focus:ring-cyan-500 focus:border-cyan-500">
                            <option value="">-- Select an Organ --</option>
                            @foreach($organs as $organ)
                                <option value="{{ $organ->id }}" {{ old('organ_id') == $organ->id ? 'selected' : '' }}>
                                    {{ $organ->name }} ({{ $organ->system->name }}) - {{ $organ->quiz ? 'Already has Quiz' : 'No Quiz' }}
                                </option>
                            @endforeach
                        </select>
                        @error('organ_id')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-medium text-slate-300 mb-2">Quiz Title</label>
                        <input type="text" name="title" id="title" class="w-full bg-slate-900 border-white/10 rounded-lg text-white placeholder-slate-500 focus:ring-cyan-500 focus:border-cyan-500" value="{{ old('title') }}" placeholder="e.g. Heart Anatomy Challenge">
                        @error('title')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-slate-300 mb-2">Description</label>
                        <textarea name="description" id="description" rows="4" class="w-full bg-slate-900 border-white/10 rounded-lg text-white placeholder-slate-500 focus:ring-cyan-500 focus:border-cyan-500" placeholder="Brief description of the quiz...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-white/5">
                        <a href="{{ route('admin.quizzes.index') }}" class="px-4 py-2 border border-white/10 text-slate-300 rounded-lg hover:bg-white/5 transition-colors">Cancel</a>
                        <button type="submit" class="px-6 py-2 bg-cyan-600 hover:bg-cyan-500 text-white font-bold rounded-lg shadow-lg transition-colors">
                            Create Quiz
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
