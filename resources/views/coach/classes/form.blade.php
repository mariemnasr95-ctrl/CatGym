<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <a href="{{ route('dashboard') }}" class="text-sm underline">← Dashboard</a>
        <h1 class="text-2xl font-bold my-4">{{ $class ? 'Edit class' : 'New class' }}</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ $class ? route('coach.classes.update', $class) : route('coach.classes.store') }}"
              class="bg-white p-6 rounded shadow grid gap-3">
            @csrf
            @if ($class) @method('PUT') @endif

            <input name="title" class="border rounded" placeholder="Title" value="{{ old('title', $class->title ?? '') }}" required>
            <textarea name="description" rows="3" class="border rounded" placeholder="Description">{{ old('description', $class->description ?? '') }}</textarea>

            <select name="category_id" class="border rounded" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $class->category_id ?? '') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <div class="grid grid-cols-2 gap-3">
                <select name="day" class="border rounded">
                    @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                        <option @selected(old('day', $class->day ?? '') === $day)>{{ $day }}</option>
                    @endforeach
                </select>
                <input type="time" name="start_time" class="border rounded" value="{{ old('start_time', substr($class->start_time ?? '08:00', 0, 5)) }}" required>
                <input type="number" name="capacity" class="border rounded" placeholder="Capacity" value="{{ old('capacity', $class->capacity ?? '') }}" required>
                <input type="number" step="0.01" name="price" class="border rounded" placeholder="Price (TND)" value="{{ old('price', $class->price ?? '') }}" required>
            </div>

            <select name="level" class="border rounded">
                @foreach (['beginner','intermediate','advanced'] as $level)
                    <option value="{{ $level }}" @selected(old('level', $class->level ?? '') === $level)>
                        {{ ucfirst($level) }}
                    </option>
                @endforeach
            </select>

            <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Save</button>
        </form>
    </div>
</x-app-layout>
