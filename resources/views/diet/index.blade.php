<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Diet Plans</h1>
    @if (auth()->user()->role === 'coach')
        <a href="{{ route('diet.create') }}" class="bg-gray-900 text-white rounded px-4 py-2 text-sm">+ New diet plan</a>
    @endif
   </div>
   

@if (session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
@endif

        <div class="grid md:grid-cols-3 gap-4">
            @forelse ($plans as $plan)
                <a href="{{ route('diet.show', $plan) }}" class="block bg-white p-5 rounded shadow hover:bg-gray-50">
                    <h2 class="text-lg font-semibold">{{ $plan->title ?? $plan->name ?? 'Diet Plan' }}</h2>
                    @if (auth()->user()->role !== 'client')
                         <p class="text-xs text-gray-500 mt-1">For: {{ $clients[(string) ($plan->client_id ?? $plan->user_id ?? '')]->name ?? 'Unknown client' }}</p>
                    @endif
                    @if ($plan->goal)
                        <p class="text-sm text-gray-600 mt-1">{{ $plan->goal }}</p>
                    @endif
                    @if ($plan->calories)
                        <p class="font-bold mt-3">{{ number_format($plan->calories) }} kcal/day</p>
                    @endif
                    @if ($plan->duration_days)
                        <p class="text-sm text-gray-600 mt-1">{{ $plan->duration_days }} days</p>
                    @endif
                </a>
            @empty
                <p class="text-sm text-gray-600">No diet plans available yet.</p>
            @endforelse
            @if (!empty($canEdit))
    <div class="flex gap-3 mt-6">
        <a href="{{ route('diet.edit', $plan) }}" class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Edit</a>
        <form method="POST" action="{{ route('diet.destroy', $plan) }}" onsubmit="return confirm('Delete this diet plan?')">
            @csrf @method('DELETE')
            <button class="border border-red-500 text-red-600 rounded px-4 py-2 text-sm">Delete</button>
        </form>
    </div>
@endif
        </div>
    </div>
</x-app-layout>
