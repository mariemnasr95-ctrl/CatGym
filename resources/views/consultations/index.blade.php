<x-app-layout>
    <div class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold">Consultations</h1>
        <p class="text-sm text-gray-600 mb-4">
            @if (auth()->user()->role === 'admin')
                Reports from clients and coaches. You review each one and make the decision.
            @else
                Report a problem to the administration. Only the administration decides.
            @endif
        </p>

        @if (session('success')) <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ $errors->first() }}</div> @endif

        @if (auth()->user()->role === 'client')
            <form method="POST" action="{{ route('consultations.store') }}" class="bg-white p-4 rounded shadow mb-6 space-y-3">
                @csrf
                <h2 class="font-semibold">Report a coach</h2>
                <select name="coach_id" class="border rounded w-full" required>
                    <option value="">Choose a coach</option>
                    @foreach ($coaches as $coach)
                        <option value="{{ $coach->id }}" @selected(old('coach_id') == $coach->id)>
                            {{ $coach->user->name }} · {{ $coach->specialty }}
                        </option>
                    @endforeach
                </select>
                <input name="subject" value="{{ old('subject') }}" class="border rounded w-full" placeholder="Subject" maxlength="150" required>
                <textarea name="message" rows="3" class="border rounded w-full" placeholder="Explain what happened" maxlength="2000" required>{{ old('message') }}</textarea>
                <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Send to the administration</button>
            </form>
        @elseif (auth()->user()->role === 'coach')
            <form method="POST" action="{{ route('consultations.store') }}" class="bg-white p-4 rounded shadow mb-6 space-y-3">
                @csrf
                <h2 class="font-semibold">Report a client</h2>
                <select name="client_id" class="border rounded w-full" required>
                    <option value="">Choose a client</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
                <input name="subject" value="{{ old('subject') }}" class="border rounded w-full" placeholder="Subject" maxlength="150" required>
                <textarea name="message" rows="3" class="border rounded w-full" placeholder="Explain what happened" maxlength="2000" required>{{ old('message') }}</textarea>
                <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Send to the administration</button>
            </form>
        @endif

        <div class="space-y-3">
            @forelse ($consultations as $consultation)
                @php($role = $consultation->viewerRole(auth()->user()))
                @php($coach = $coaches[(string) $consultation->coach_id] ?? null)
                @php($client = $clients[(string) $consultation->user_id] ?? null)
                <a href="{{ route('consultations.show', $consultation) }}" class="block bg-white p-4 rounded shadow hover:bg-gray-50">
                    @if ($role === 'accused')
                        <div class="flex justify-between gap-4">
                            <span class="font-semibold">Note from the administration</span>
                            <span class="text-sm text-gray-600">{{ $consultation->decided_at?->format('d/m/Y') }}</span>
                        </div>
                    @else
                        <div class="flex justify-between gap-4">
                            <span class="font-semibold">{{ $consultation->subject }}</span>
                            <span class="text-sm {{ $consultation->status === 'pending' ? 'text-amber-600' : 'text-green-700' }}">
                                {{ $consultation->status === 'pending' ? 'Waiting for the administration' : 'Decided' }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">
                            @if ($role === 'admin')
                                {{ $consultation->accuserRole() === 'client' ? 'Client' : 'Coach' }} reports
                                {{ $consultation->accuserRole() === 'client' ? 'coach' : 'client' }}:
                                {{ $consultation->accuserRole() === 'client' ? ($client?->name ?? 'Unavailable') : ($coach?->user?->name ?? 'Unavailable') }}
                                →
                                {{ $consultation->accuserRole() === 'client' ? ($coach?->user?->name ?? 'Unavailable') : ($client?->name ?? 'Unavailable') }}
                            @else
                                You reported:
                                {{ $consultation->accuserRole() === 'client' ? ($coach?->user?->name ?? 'Unavailable') : ($client?->name ?? 'Unavailable') }}
                            @endif
                        </p>
                    @endif
                </a>
            @empty
                <p class="text-sm text-gray-600">No consultations yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>