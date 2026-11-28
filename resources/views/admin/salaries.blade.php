<x-app-layout>
    <div class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Coach salaries</h1>
        @if (session('success')) <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div> @endif

        <form method="GET" class="mb-4 flex gap-2 items-center text-sm">
            <label>Month</label>
            <input type="month" name="month" value="{{ $month }}" class="border rounded">
            <button class="border rounded px-3 py-1">Show</button>
        </form>

        @foreach ($coaches as $c)
            @php($isPaid = in_array((string) $c->user_id, $paid))
            <div class="bg-white p-4 rounded shadow mb-2 flex flex-wrap justify-between items-center gap-3">
                <div>
                    <p class="font-semibold">{{ $c->user->name ?? '?' }}</p>
                    <p class="text-sm text-gray-600">{{ $c->specialty }}</p>
                </div>
                <form method="POST" action="{{ route('admin.salaries.update', $c) }}" class="flex gap-2 items-center">
                    @csrf @method('PUT')
                    <input type="number" step="0.01" name="monthly_salary" value="{{ $c->monthly_salary ?? 0 }}" class="border rounded w-32">
                    <button class="text-sm underline">Save</button>
                </form>
                @if ($isPaid)
                    <span class="text-sm text-green-700">Paid for {{ $month }}</span>
                @else
                    <form method="POST" action="{{ route('admin.salaries.pay', $c) }}">
                        @csrf
                        <input type="hidden" name="month" value="{{ $month }}">
                        <button class="bg-gray-900 text-white rounded px-3 py-1 text-sm">Pay {{ $month }}</button>
                    </form>
                @endif
            </div>
        @endforeach

        <h2 class="font-semibold mt-8 mb-2">Recent payments</h2>
        <div class="bg-white rounded shadow">
            @forelse ($history as $h)
                <div class="flex justify-between p-3 border-b text-sm">
                    <span>{{ $h->month }} · {{ optional($coaches->firstWhere('user_id', $h->coach_user_id))->user->name ?? 'Coach' }}</span>
                    <span class="font-semibold">{{ number_format($h->amount, 2) }} TND</span>
                </div>
            @empty
                <p class="p-3 text-sm text-gray-600">No payments yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
