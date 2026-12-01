<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-bold">Messages</h1>
        <p class="text-sm text-gray-600 mb-4">
            @if (auth()->user()->role === 'coach')
                Private conversations with your clients.
            @else
                Private conversations with the coaches.
            @endif
        </p>

        <div class="space-y-2">
            @forelse ($people as $person)
                @php($message = $last[(string) $person->id] ?? null)
                <a href="{{ route('direct.show', $person) }}" class="block bg-white p-4 rounded shadow hover:bg-gray-50">
                    <span class="font-semibold">{{ $person->name }}</span>
                    <p class="text-sm text-gray-600 mt-1 truncate">
                        {{ $message ? $message->sender_name.': '.$message->body : 'No messages yet' }}
                    </p>
                </a>
            @empty
                <p class="text-sm text-gray-600">Nobody to chat with yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>