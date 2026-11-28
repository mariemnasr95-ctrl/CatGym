<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <a href="{{ route('diet.index') }}" class="text-sm underline">← All diet plans</a>

        <div class="bg-white p-6 rounded shadow mt-4">
            <h1 class="text-2xl font-bold">{{ $plan->title ?? $plan->name ?? 'Diet Plan' }}</h1>

            @if ($plan->goal)
                <p class="text-gray-600 mt-2">Goal: {{ $plan->goal }}</p>
            @endif
            @if ($plan->description)
                <p class="mt-4 whitespace-pre-line">{{ $plan->description }}</p>
            @endif

            <div class="flex flex-wrap gap-4 mt-5 text-sm">
                @if ($plan->calories)
                    <span class="bg-gray-100 rounded px-3 py-2">{{ number_format($plan->calories) }} kcal/day</span>
                @endif
                @if ($plan->duration_days)
                    <span class="bg-gray-100 rounded px-3 py-2">{{ $plan->duration_days }} days</span>
                @endif
                @if ($plan->status)
                    <span class="bg-gray-100 rounded px-3 py-2">{{ ucfirst($plan->status) }}</span>
                @endif
            </div>

            @if (is_array($plan->meals))
                <div class="mt-6">
                    <h2 class="font-semibold mb-2">Meals</h2>
                    <ul class="list-disc ms-5 space-y-1">
                        @foreach ($plan->meals as $meal)
                            @if (is_array($meal))
                                <li>
                                    {{ $meal['name'] ?? $meal['title'] ?? '' }}
                                    @if (!empty($meal['description'])) — {{ $meal['description'] }} @endif
                                </li>
                            @else
                                <li>{{ $meal }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
