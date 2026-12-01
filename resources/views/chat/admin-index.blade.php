<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-bold">Chat</h1>
        <p class="text-sm text-gray-600 mb-4">Private conversations between you and the coaches. Clients can write to you too, and you can start a conversation with anyone.</p>

        <div class="space-y-2">
            @forelse ($members as $member)
                @php($message = $last[(string) $member->id] ?? null)
                <a href="{{ route('admin.chat.show', $member) }}" class="block bg-white p-4 rounded shadow hover:bg-gray-50">
                    <div class="flex justify-between gap-4">
                        <span class="font-semibold">{{ $member->name }}</span>
                        <span class="text-xs uppercase text-gray-500">{{ $member->role }}</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-1 truncate">
                        {{ $message ? $message->sender_name.': '.$message->body : 'No messages yet' }}
                    </p>
                </a>
            @empty
                <p class="text-sm text-gray-600">No coaches or clients yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>