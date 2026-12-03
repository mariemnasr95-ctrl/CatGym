<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Our coaches</h1>
        <form method="GET" class="flex gap-2 mb-6">
            <input type="search" name="q" value="{{ request('q') }}" maxlength="100"
                   placeholder="Search a coach by name or specialty..."
                   class="border rounded px-3 py-2 flex-1 bg-white">
            <button class="bg-gray-900 text-white rounded px-4 py-2">Search</button>
            @if (request('q'))
                <a href="{{ route('coaches.index') }}" class="border rounded px-4 py-2 bg-white">Clear</a>
            @endif
        </form>

        @if (request('q') && $coaches->isEmpty())
            <p class="text-gray-600 mb-4">No coach found for "{{ request('q') }}".</p>
        @endif

        <div class="grid md:grid-cols-3 gap-4">
            @foreach ($coaches as $item)
                @php($coach = $item['coach'])
                @php($stats = $item['stats'])
                <a href="{{ route('coaches.show', $coach) }}" class="bg-white p-4 rounded shadow hover:bg-gray-50">
                    <h2 class="font-semibold">{{ $coach->user->name }}</h2>
                    <p class="text-sm text-gray-600">{{ $coach->specialty }}</p>
                    <p class="text-sm mt-2">
                        @if ($stats['avg']) ★ {{ $stats['avg'] }} ({{ $stats['count'] }} reviews)
                        @else No reviews yet @endif
                    </p>
                    <p class="text-xs text-gray-500">{{ $stats['classes']->count() }} classes</p>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>
