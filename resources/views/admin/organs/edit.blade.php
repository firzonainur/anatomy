<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Organ') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-800 overflow-hidden shadow-xl sm:rounded-lg border border-white/5 p-8">
                
                <form method="POST" action="{{ route('admin.organs.update', $organ) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">Organ Name</label>
                            <input type="text" name="name" value="{{ $organ->name }}" required class="w-full bg-slate-900 border-white/10 rounded-lg text-white placeholder-slate-500 focus:ring-cyan-500 focus:border-cyan-500">
                            @error('name')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">Slug</label>
                            <input type="text" name="slug" value="{{ $organ->slug }}" required class="w-full bg-slate-900 border-white/10 rounded-lg text-white placeholder-slate-500 focus:ring-cyan-500 focus:border-cyan-500">
                            @error('slug')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Anatomy System</label>
                        <select name="system_id" required class="w-full bg-slate-900 border-white/10 rounded-lg text-white focus:ring-cyan-500 focus:border-cyan-500">
                            @foreach($systems as $system)
                                <option value="{{ $system->id }}" {{ $organ->system_id == $system->id ? 'selected' : '' }}>
                                    {{ $system->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('system_id')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Description</label>
                        <textarea name="description" rows="4" class="w-full bg-slate-900 border-white/10 rounded-lg text-white placeholder-slate-500 focus:ring-cyan-500 focus:border-cyan-500">{{ $organ->description }}</textarea>
                        @error('description')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Current Thumbnail</label>
                        @if($organ->image)
                            <img src="{{ Storage::url($organ->image) }}" class="w-32 h-32 rounded-lg bg-slate-700 object-cover mb-2" alt="Current Thumbnail">
                        @else
                            <p class="text-slate-500 text-sm mb-2">No thumbnail uploaded</p>
                        @endif
                        <label class="block text-sm font-medium text-slate-300 mb-2 mt-4">Upload New Thumbnail (Optional)</label>
                        <input type="file" name="thumbnail_path" accept="image/*" class="block w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-cyan-900/20 file:text-cyan-400 hover:file:bg-cyan-900/40 cursor-pointer bg-slate-900 rounded-lg border border-white/10">
                        @error('thumbnail_path')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Current 3D Model</label>
                        @if($organ->model_path)
                            <p class="text-green-400 text-sm mb-2 flex items-center gap-2">
                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                                Model uploaded: {{ basename($organ->model_path) }}
                            </p>
                        @else
                            <p class="text-slate-500 text-sm mb-2">No 3D model uploaded</p>
                        @endif
                        <label class="block text-sm font-medium text-slate-300 mb-2 mt-4">Upload New 3D Model (Optional)</label>
                        <input type="file" name="model_path" accept=".glb,.gltf,.obj,.fbx" class="block w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-900/20 file:text-purple-400 hover:file:bg-purple-900/40 cursor-pointer bg-slate-900 rounded-lg border border-white/10">
                        <p class="text-slate-500 text-xs mt-1">Supported formats: GLB, GLTF, OBJ, FBX (Max 50MB)</p>
                        @error('model_path')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-between pt-4 border-t border-white/5">
                        <a href="{{ route('admin.organs.index') }}" class="px-4 py-2 border border-white/10 text-slate-300 rounded-lg hover:bg-white/5 transition-colors">Cancel</a>
                        <button type="submit" class="px-6 py-2 bg-cyan-600 hover:bg-cyan-500 text-white font-bold rounded-lg shadow-lg transition-colors">
                            Update Organ
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    
    <script>
        lucide.createIcons();
    </script>
</x-app-layout>
