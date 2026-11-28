<x-app-layout>
    <div class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Consultations</h1>

        @if (session('success')) <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ $errors->first() }}</div> @endif

        @if (auth()->user()->role === 'client')
            <form method="POST" action="{{ route('consultations.store') }}" class="bg-white p-4 rounded shadow mb-6 space-y-3">
                @csrf
                <h2 class="font-semibold">Ask a coach</h2>
                <select name="coach_id" class="border rounded w-full" required>
                    <option value="">Choose a coach</option>
                    @foreach ($coaches as $coach)
                        <option value="{{ $coach->id }}" @selected(old('coach_id') == $coach->id)>
                            {{ $coach->user->name }} · {{ $coach->specialty }}
                        </option>
                    @endforeach
                </select>
                <input name="subject" value="{{ old('subject') }}" class="border rounded w-full" placeholder="Subject" maxlength="150" required>
                <textarea name="message" rows="3" class="border rounded w-full" placeholder="Your message" maxlength="2000" required>{{ old('message') }}</textarea>
                <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Start consultation</button>
            </form>
        @endif

        <div class="space-y-3">
            @forelse ($consultations as $consultation)
                @php($coach = $coaches[(string) $consultation->coach_id] ?? null)
                @php($client = $clients[(string) $consultation->user_id] ?? null)
                <a href="{{ route('consultations.show', $consultation) }}" class="block bg-white p-4 rounded shadow hover:bg-gray-50">
                    <div class="flex justify-between gap-4">
                        <span class="font-semibold">{{ $consultation->subject }}</span>
                        <span class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $consultation->status)) }}</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">
                        @if (auth()->user()->role === 'client')
                            Coach: {{ $coach?->user?->name ?? 'Unavailable' }}
                        @else
                            Client: {{ $client?->name ?? 'Unavailable' }}
                        @endif
                    </p>
                </a>
            @empty
                <p class="text-sm text-gray-600">No consultations yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
