<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        @if (session('success')) <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div> @endif
        <h1 class="text-2xl font-bold mb-4">Coach dashboard</h1>

        <div class="grid md:grid-cols-4 gap-4 mb-8">
            <a href="{{ route('coach.earnings') }}" class="bg-white p-4 rounded shadow hover:bg-gray-50">
                <p class="text-sm text-gray-500">Monthly salary</p>
                <p class="text-xl font-bold">{{ number_format($coach->monthly_salary ?? 0, 2) }} TND</p>
            </a>
            <a href="{{ route('coach.earnings') }}" class="bg-white p-4 rounded shadow hover:bg-gray-50">
                <p class="text-sm text-gray-500">Tips this month</p>
                <p class="text-xl font-bold">{{ number_format($tipsMonth, 2) }} TND</p>
            </a>
            <a href="{{ route('coach.earnings') }}" class="bg-white p-4 rounded shadow hover:bg-gray-50">
                <p class="text-sm text-gray-500">Tips total</p>
                <p class="text-xl font-bold">{{ number_format($tipsTotal, 2) }} TND</p>
            </a>
            <a href="{{ route('consultations.index') }}" class="bg-white p-4 rounded shadow hover:bg-gray-50">
                <p class="text-sm text-gray-500">Pending requests</p>
                <p class="text-xl font-bold">{{ $pending }}</p>
            </a>
        </div>

        <div class="flex justify-between items-center mb-3">
            <h2 class="text-xl font-bold">My classes</h2>
            <a href="{{ route('coach.classes.create') }}" class="bg-gray-900 text-white rounded px-4 py-2 text-sm">+ Add class</a>
        </div>

        @forelse ($classes as $class)
            <div class="bg-white p-4 rounded shadow mb-2 flex justify-between items-center">
                <div>
                    <a href="{{ route('classes.show', $class) }}" class="font-semibold underline">{{ $class->title }}</a>
                    <p class="text-sm text-gray-600">
                        {{ $class->category->name }} · {{ $class->day }} at {{ \Illuminate\Support\Str::limit($class->start_time, 5, '') }}
                        · {{ number_format($class->price, 2) }} TND · {{ $class->booked }}/{{ $class->capacity }} booked
                    </p>
                </div>
                <div class="flex gap-4 items-center text-sm">
                    <a href="{{ route('coach.classes.edit', $class) }}" class="underline">Edit</a>
                    <form method="POST" action="{{ route('coach.classes.destroy', $class) }}"
                          onsubmit="return confirm('Delete this class and its bookings?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-600">You have no classes yet.</p>
        @endforelse
    </div>
</x-app-layout>
