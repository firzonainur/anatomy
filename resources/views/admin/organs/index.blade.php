<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Manage Organs') }}
            </h2>
            <a href="{{ route('admin.organs.create') }}" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-lg text-sm font-bold shadow-lg transition-colors">
                Add Organ
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg border border-white/5">
                <div class="p-6 text-slate-300">
                    
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-500/10 border border-green-500/50 text-green-400 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-700">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Preview</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Organ Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">System</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Model Asset</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-slate-800 divide-y divide-slate-700">
                                @forelse($organs as $organ)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($organ->image)
                                                <img src="{{ Storage::url($organ->image) }}" class="w-12 h-12 rounded-lg bg-slate-700 object-cover" alt="{{ $organ->name }}">
                                            @else
                                                <div class="w-12 h-12 rounded-lg bg-slate-700 flex items-center justify-center text-xs">No Img</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-white font-medium">{{ $organ->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-slate-400">{{ $organ->system->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($organ->modelAsset)
                                                <span class="px-2 py-1 text-xs font-medium bg-green-900/30 text-green-400 rounded-full">3D Ready</span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-medium bg-red-900/30 text-red-400 rounded-full">Missing Model</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium flex justify-end gap-2">
                                            <a href="{{ route('admin.organs.edit', $organ->id) }}" class="text-cyan-400 hover:text-cyan-300">Edit</a>
                                            <form action="{{ route('admin.organs.destroy', $organ->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this organ?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-400">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-slate-500 italic">No organs found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
