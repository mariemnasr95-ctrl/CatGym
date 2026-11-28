<x-app-layout>
    <div class="max-w-4xl mx-auto p-6">
        @if (session('success')) <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div> @endif

        <h2 class="text-xl font-bold mb-3">My subscription</h2>
        @if (session('error')) <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div> @endif
        @if ($subscription)
            <div class="bg-white p-4 rounded shadow mb-8">
                <p class="font-semibold">{{ $subscription->plan_name }} · {{ number_format($subscription->price, 2) }} TND</p>
                <p class="text-sm text-gray-600">
                    Valid until {{ $subscription->end_date->format('d/m/Y') }}
                </p>
                <form method="POST" action="{{ route('subscriptions.cancel', $subscription) }}" class="mt-3 flex gap-2 items-center">
                    @csrf
                    @method('DELETE')
                    <select name="cancel_reason" class="border rounded text-sm">
                        <option value="too_expensive">Too expensive</option>
                        <option value="moved_away">Moved away</option>
                        <option value="schedule">Schedule doesn't fit</option>
                        <option value="coach_left">Coach left</option>
                        <option value="other">Other</option>
                    </select>
                    <button class="text-sm text-red-600 underline">Cancel subscription</button>
                </form>
            </div>
        @else
            <p class="mb-8 text-sm">No active subscription. <a href="{{ route('plans.index') }}" class="underline">See plans</a></p>
        @endif

        <h1 class="text-2xl font-bold mb-4">My bookings</h1>

        @forelse ($bookings as $booking)
            @php($class = $classes[(string) $booking->gym_class_id] ?? null)
            @if ($class)
                <div class="bg-white p-4 rounded shadow mb-3 flex justify-between items-center">
                    <div>
                        <p class="font-semibold">{{ $class->title }}</p>
                        <p class="text-sm text-gray-600">
                            {{ $class->category->name }} · {{ $class->day }} at {{ \Illuminate\Support\Str::limit($class->start_time, 5, '') }}
                            · {{ number_format($class->price, 2) }} TND
                        </p>
                    </div>
                    <form method="POST" action="{{ route('bookings.destroy', $booking) }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm text-red-600 underline">Cancel</button>
                    </form>
                </div>
            @endif
        @empty
            <p>You have no bookings yet. <a href="{{ route('classes.index') }}" class="underline">Browse classes</a></p>
        @endforelse

        <h2 class="text-xl font-bold mt-8 mb-3">My favorites</h2>
        @forelse ($favorites as $favorite)
            <a href="{{ route('classes.show', $favorite) }}" class="block bg-white p-3 rounded shadow mb-2 hover:bg-gray-50">
                {{ $favorite->title }} · {{ $favorite->day }} · {{ number_format($favorite->price, 2) }} TND
            </a>
        @empty
            <p class="text-sm text-gray-600">No favorites yet.</p>
        @endforelse
    </div>
</x-app-layout>
