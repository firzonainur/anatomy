<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Anatomy System') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-800 overflow-hidden shadow-xl sm:rounded-lg border border-white/5 p-8">
                
                <form method="POST" action="{{ route('admin.systems.update', $system) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">System Name</label>
                        <input type="text" name="name" value="{{ $system->name }}" required class="w-full bg-slate-900 border-white/10 rounded-lg text-white placeholder-slate-500 focus:ring-cyan-500 focus:border-cyan-500">
                        @error('name')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Slug</label>
                        <input type="text" name="slug" value="{{ $system->slug }}" required class="w-full bg-slate-900 border-white/10 rounded-lg text-white placeholder-slate-500 focus:ring-cyan-500 focus:border-cyan-500">
                        @error('slug')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Description</label>
                        <textarea name="description" rows="4" class="w-full bg-slate-900 border-white/10 rounded-lg text-white placeholder-slate-500 focus:ring-cyan-500 focus:border-cyan-500">{{ $system->description }}</textarea>
                        @error('description')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Current Icon</label>
                        @if($system->icon)
                            <img src="{{ Storage::url($system->icon) }}" class="w-20 h-20 rounded-lg bg-slate-700 object-cover mb-2" alt="Current Icon">
                        @else
                            <p class="text-slate-500 text-sm mb-2">No icon uploaded</p>
                        @endif
                        <label class="block text-sm font-medium text-slate-300 mb-2 mt-4">Upload New Icon (Optional)</label>
                        <input type="file" name="icon" class="block w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-cyan-900/20 file:text-cyan-400 hover:file:bg-cyan-900/40 cursor-pointer bg-slate-900 rounded-lg border border-white/10">
                        @error('icon')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-between pt-4 border-t border-white/5">
                        <a href="{{ route('admin.systems.index') }}" class="px-4 py-2 border border-white/10 text-slate-300 rounded-lg hover:bg-white/5 transition-colors">Cancel</a>
                        <button type="submit" class="px-6 py-2 bg-cyan-600 hover:bg-cyan-500 text-white font-bold rounded-lg shadow-lg transition-colors">
                            Update System
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
