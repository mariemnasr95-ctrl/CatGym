<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <a href="{{ route('coaches.index') }}" class="text-sm underline">← All coaches</a>

        <div class="bg-white p-6 rounded shadow mt-4">
            <h1 class="text-2xl font-bold">{{ $coach->user->name }}</h1>
            <p class="text-gray-600">{{ $coach->specialty }}</p>
            <p class="mt-2">{{ $coach->bio }}</p>
            <p class="mt-2 text-sm">
                @if ($stats['avg']) ★ {{ $stats['avg'] }} / 5 ({{ $stats['count'] }} reviews) @else No reviews yet @endif
            </p>
        </div>

        @if (session('success')) <div class="bg-green-100 text-green-800 p-3 rounded mt-4">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="bg-red-100 text-red-800 p-3 rounded mt-4">{{ session('error') }}</div> @endif
        @if ($errors->any()) <div class="bg-red-100 text-red-800 p-3 rounded mt-4">{{ $errors->first() }}</div> @endif

        @auth
            @if (auth()->user()->role === 'client')
                <form id="tip" method="POST" action="{{ route('tips.store', $coach) }}" class="bg-white p-4 rounded shadow mt-4 flex gap-2 items-end">
                    @csrf
                    <input type="number" step="0.5" min="1" max="500" name="amount" class="border rounded w-28" placeholder="TND" required>
                    <input name="message" class="border rounded flex-1" maxlength="200" placeholder="Say thanks (optional)">
                    <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Send tip</button>
                </form>
            @endif
        @endauth

        <h2 class="font-semibold mt-6 mb-2">Classes by {{ $coach->user->name }}</h2>
        @forelse ($stats['classes'] as $class)
            <a href="{{ route('classes.show', $class) }}" class="block bg-white p-3 rounded shadow mb-2 hover:bg-gray-50">
                {{ $class->title }} · {{ $class->day }} at {{ \Illuminate\Support\Str::limit($class->start_time, 5, '') }}
                · {{ number_format($class->price, 2) }} TND
            </a>
        @empty
            <p class="text-sm text-gray-600">No classes yet.</p>
        @endforelse
    </div>
</x-app-layout>
