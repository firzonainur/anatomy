<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Manage Anatomy Systems') }}
            </h2>
            <a href="{{ route('admin.systems.create') }}" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-lg text-sm font-bold shadow-lg transition-colors">
                Add System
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Icon</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">System Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Slug</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Organs Count</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-slate-800 divide-y divide-slate-700">
                                @forelse($systems as $system)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($system->icon)
                                                <img src="{{ Storage::url($system->icon) }}" class="w-8 h-8 rounded bg-slate-700 object-cover" alt="Icon">
                                            @else
                                                <div class="w-8 h-8 rounded bg-slate-700 flex items-center justify-center text-xs">N/A</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-white font-medium">{{ $system->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-slate-400">{{ $system->slug }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-slate-400">{{ $system->organs->count() }} Organs</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium flex justify-end gap-2">
                                            <a href="{{ route('admin.systems.edit', $system->id) }}" class="text-cyan-400 hover:text-cyan-300">Edit</a>
                                            <form action="{{ route('admin.systems.destroy', $system->id) }}" method="POST" onsubmit="return confirm('Are you sure? This will delete all organs in this system!');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-400">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-slate-500 italic">No anatomy systems found.</td>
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
