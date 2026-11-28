<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <a href="{{ route('consultations.index') }}" class="text-sm underline">← All consultations</a>

        @if (session('success')) <div class="bg-green-100 text-green-800 p-3 rounded my-4">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="bg-red-100 text-red-800 p-3 rounded my-4">{{ $errors->first() }}</div> @endif

        <div class="bg-white p-5 rounded shadow mt-4">
            <div class="flex justify-between gap-4">
                <h1 class="text-xl font-bold">{{ $consultation->subject }}</h1>
                <span>{{ ucfirst(str_replace('_', ' ', $consultation->status)) }}</span>
            </div>
            <p class="text-sm text-gray-600 mt-1">
                Coach: {{ $coach?->user?->name ?? 'Unavailable' }}
                · Client: {{ $client?->name ?? 'Unavailable' }}
            </p>

            @if (auth()->user()->role === 'coach')
                <form method="POST" action="{{ route('consultations.status', $consultation) }}" class="mt-4 flex gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="border rounded text-sm">
                        @foreach (['pending', 'in_progress', 'closed'] as $status)
                            <option value="{{ $status }}" @selected($consultation->status === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                    <button class="border rounded px-3 py-1 text-sm">Update status</button>
                </form>
            @endif
        </div>

        <div class="space-y-3 mt-4">
            @forelse ($messages as $message)
                <div class="bg-white p-4 rounded shadow">
                    <p class="text-sm font-semibold">{{ $message->user_name }}</p>
                    <p class="mt-1 whitespace-pre-line">{{ $message->message }}</p>
                    <p class="text-xs text-gray-500 mt-2">{{ $message->created_at?->format('d/m/Y H:i') }}</p>
                </div>
            @empty
                <p class="text-sm text-gray-600">No messages yet.</p>
            @endforelse
        </div>

        @if ($consultation->status !== 'closed')
            <form method="POST" action="{{ route('consultations.message', $consultation) }}" class="bg-white p-4 rounded shadow mt-4">
                @csrf
                <label for="message" class="block font-semibold mb-2">Reply</label>
                <textarea id="message" name="message" rows="3" maxlength="2000" required class="border rounded w-full">{{ old('message') }}</textarea>
                <button class="mt-2 bg-gray-900 text-white rounded px-4 py-2 text-sm">Send message</button>
            </form>
        @endif
    </div>
</x-app-layout>
