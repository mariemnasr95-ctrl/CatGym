<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <a href="{{ route('diet.index') }}" class="text-sm underline">← All diet plans</a>
        <h1 class="text-2xl font-bold my-4">{{ $plan ? 'Edit diet plan' : 'New diet plan' }}</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ $errors->first() }}</div>
        @endif

        <form method="POST"
              action="{{ $plan ? route('diet.update', $plan) : route('diet.store') }}"
              class="bg-white p-6 rounded shadow grid gap-3">
            @csrf
            @if ($plan) @method('PUT') @endif

            <label class="text-sm font-semibold">Client</label>
            <select name="client_id" class="border rounded" required>
                <option value="">— Choose a client —</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}"
                        @selected((string) old('client_id', $plan->client_id ?? $plan->user_id ?? '') === (string) $client->id)>
                        {{ $client->name }} ({{ $client->email }})
                    </option>
                @endforeach
            </select>

            <input name="title" class="border rounded" placeholder="Title (e.g. Muscle gain plan)"
                   value="{{ old('title', $plan->title ?? '') }}" required>
            <input name="goal" class="border rounded" placeholder="Goal (e.g. Lose 5 kg)"
                   value="{{ old('goal', $plan->goal ?? '') }}">
            <textarea name="description" rows="3" class="border rounded"
                      placeholder="Description / advice">{{ old('description', $plan->description ?? '') }}</textarea>

            <div class="grid grid-cols-2 gap-3">
                <input type="number" name="calories" class="border rounded" placeholder="Calories per day"
                       value="{{ old('calories', $plan->calories ?? '') }}" required>
                <input type="number" name="duration_days" class="border rounded" placeholder="Duration (days)"
                       value="{{ old('duration_days', $plan->duration_days ?? '') }}" required>
            </div>

            <select name="status" class="border rounded">
                @foreach (['active' => 'Active', 'completed' => 'Completed'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $plan->status ?? 'active') === $value)>{{ $label }}</option>
                @endforeach
            </select>

            @php
                $mealsText = old('meals', collect($plan->meals ?? [])
                    ->map(fn ($m) => is_array($m) ? trim(($m['name'] ?? $m['title'] ?? '').' '.($m['description'] ?? '')) : $m)
                    ->implode("\n"));
            @endphp
            <label class="text-sm font-semibold">Meals <span class="font-normal text-gray-500">(one per line)</span></label>
            <textarea name="meals" rows="6" class="border rounded" required
                      placeholder="Breakfast: eggs and oats&#10;Lunch: chicken and rice&#10;Dinner: tuna and salad">{{ $mealsText }}</textarea>

            <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Save</button>
        </form>
    </div>
</x-app-layout>