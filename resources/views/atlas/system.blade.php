<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $system->name }} - Anatomy Atlas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100">
    <div class="min-h-screen">
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between">
                <h1 class="text-3xl font-bold text-gray-900">
                    <a href="{{ route('atlas.index') }}">Human Anatomy Atlas</a>
                </h1>
                <nav>
                    <a href="{{ route('atlas.index') }}" class="text-sm text-gray-700 underline">Back to Atlas</a>
                </nav>
            </div>
        </header>

        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-4">{{ $system->name }}</h2>
                <p class="text-gray-600 mb-6">{{ $system->description }}</p>
                
                <h3 class="text-xl font-semibold mb-3">Organs in this System:</h3>
                @if($system->organs->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($system->organs as $organ)
                            <div class="bg-gray-50 border p-4 rounded hover:bg-gray-100 transition">
                                <h4 class="font-bold">{{ $organ->name }}</h4>
                                <a href="{{ route('atlas.show', ['system' => $system->slug, 'organ' => $organ->slug]) }}" class="text-blue-500 hover:underline mt-2 inline-block">View 3D Model &rarr;</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">No organs added to this system yet.</p>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
