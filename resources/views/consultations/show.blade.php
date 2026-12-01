<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <a href="{{ route('consultations.index') }}" class="text-sm underline">← All consultations</a>

        @if (session('success')) <div class="bg-green-100 text-green-800 p-3 rounded my-4">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="bg-red-100 text-red-800 p-3 rounded my-4">{{ $errors->first() }}</div> @endif

        {{-- ACCUSED: only the note written by the administration --}}
        @if ($role === 'accused')
            <div class="bg-white p-5 rounded shadow mt-4">
                <h1 class="text-xl font-bold">Note from the administration</h1>
                <p class="text-xs text-gray-500 mt-1">{{ $consultation->decided_at?->format('d/m/Y H:i') }}</p>
                <p class="mt-4 whitespace-pre-line">{{ $consultation->note_to_accused }}</p>
            </div>
        @else
            @php($accuserIsClient = $consultation->accuserRole() === 'client')
            <div class="bg-white p-5 rounded shadow mt-4">
                <div class="flex justify-between gap-4">
                    <h1 class="text-xl font-bold">{{ $consultation->subject }}</h1>
                    <span class="text-sm {{ $consultation->status === 'pending' ? 'text-amber-600' : 'text-green-700' }}">
                        {{ $consultation->status === 'pending' ? 'Waiting for the administration' : 'Decided' }}
                    </span>
                </div>
                @if ($role === 'admin')
                    <p class="text-sm text-gray-600 mt-1">
                        Reported by the {{ $accuserIsClient ? 'client' : 'coach' }}
                        <strong>{{ $accuserIsClient ? ($client?->name ?? 'Unavailable') : ($coach?->user?->name ?? 'Unavailable') }}</strong>
                        against the {{ $accuserIsClient ? 'coach' : 'client' }}
                        <strong>{{ $accuserIsClient ? ($coach?->user?->name ?? 'Unavailable') : ($client?->name ?? 'Unavailable') }}</strong>
                    </p>
                @else
                    <p class="text-sm text-gray-600 mt-1">
                        You reported {{ $accuserIsClient ? ($coach?->user?->name ?? 'Unavailable') : ($client?->name ?? 'Unavailable') }}
                    </p>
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
                    <p class="text-sm text-gray-600">No details yet.</p>
                @endforelse
            </div>

            {{-- Decision, visible to the accuser and the admin --}}
            @if ($consultation->isDecided())
                <div class="bg-white p-5 rounded shadow mt-4 border-l-4 {{ $consultation->outcome === 'upheld' ? 'border-green-600' : 'border-gray-400' }}">
                    <h2 class="font-semibold">
                        Decision: {{ $consultation->outcome === 'upheld' ? 'report upheld' : 'report dismissed' }}
                    </h2>
                    <p class="text-xs text-gray-500">{{ $consultation->decided_at?->format('d/m/Y H:i') }}</p>
                    <p class="mt-3 whitespace-pre-line">{{ $consultation->note_to_accuser }}</p>

                    @if ($role === 'admin')
                        <p class="text-sm font-semibold mt-4">Note sent to the accused</p>
                        <p class="text-sm whitespace-pre-line text-gray-700">{{ $consultation->note_to_accused ?: 'No note sent: the accused is not informed.' }}</p>
                    @endif
                </div>
            @endif

            {{-- ACCUSER: add details while waiting --}}
            @if ($role === 'accuser' && ! $consultation->isDecided())
                <form method="POST" action="{{ route('consultations.message', $consultation) }}" class="bg-white p-4 rounded shadow mt-4">
                    @csrf
                    <label for="message" class="block font-semibold mb-2">Add details</label>
                    <textarea id="message" name="message" rows="3" maxlength="2000" required class="border rounded w-full">{{ old('message') }}</textarea>
                    <button class="mt-2 bg-gray-900 text-white rounded px-4 py-2 text-sm">Send</button>
                </form>
            @endif

            {{-- ADMIN: decision form --}}
            @if ($role === 'admin')
                <form method="POST" action="{{ route('admin.consultations.decide', $consultation) }}" class="bg-white p-4 rounded shadow mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <h2 class="font-semibold">{{ $consultation->isDecided() ? 'Change the decision' : 'Make a decision' }}</h2>

                    <select name="outcome" class="border rounded w-full" required>
                        <option value="upheld" @selected(old('outcome', $consultation->outcome) === 'upheld')>Report upheld</option>
                        <option value="dismissed" @selected(old('outcome', $consultation->outcome) === 'dismissed')>Report dismissed</option>
                    </select>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Answer to the {{ $accuserIsClient ? 'client' : 'coach' }} who reported</label>
                        <textarea name="note_to_accuser" rows="3" maxlength="2000" required class="border rounded w-full">{{ old('note_to_accuser', $consultation->note_to_accuser) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Note for the {{ $accuserIsClient ? 'coach' : 'client' }} concerned (optional)</label>
                        <textarea name="note_to_accused" rows="3" maxlength="2000" class="border rounded w-full" placeholder="Leave empty if the accused should not be informed">{{ old('note_to_accused', $consultation->note_to_accused) }}</textarea>
                    </div>

                    <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Save decision</button>
                </form>
            @endif
        @endif
    </div>
</x-app-layout>