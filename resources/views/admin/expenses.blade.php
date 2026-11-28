<x-app-layout>
    <div class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Expenses</h1>
        @if (session('success')) <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ $errors->first() }}</div> @endif

        <form method="POST" action="{{ route('admin.expenses.store') }}" class="bg-white p-4 rounded shadow mb-4 grid md:grid-cols-5 gap-2">
            @csrf
            <select name="category_id" class="border rounded" required>
                @foreach ($categories as $c) <option value="{{ $c->id }}">{{ $c->name }}</option> @endforeach
            </select>
            <input type="number" step="0.01" name="amount" class="border rounded" placeholder="Amount (TND)" required>
            <input name="description" class="border rounded" placeholder="Description">
            <input type="date" name="spent_at" class="border rounded" value="{{ now()->toDateString() }}" required>
            <button class="bg-gray-900 text-white rounded px-3 text-sm">Add</button>
        </form>

        <form method="POST" action="{{ route('admin.expenses.categories.store') }}" class="mb-6 flex gap-2 text-sm">
            @csrf
            <input name="name" class="border rounded" placeholder="New category">
            <button class="underline">Add category</button>
        </form>

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="w-full text-sm">
                @forelse ($expenses as $e)
                    <tr class="border-b">
                        <td class="p-3">{{ $e->spent_at->format('d/m/Y') }}</td>
                        <td class="p-3">{{ $names[(string) $e->category_id]->name ?? 'Other' }}</td>
                        <td class="p-3 text-gray-600">{{ $e->description }}</td>
                        <td class="p-3 text-right font-semibold">{{ number_format($e->amount, 2) }} TND</td>
                        <td class="p-3 text-right">
                            <form method="POST" action="{{ route('admin.expenses.destroy', $e) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-600 underline text-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="p-3 text-gray-600">No expenses yet.</td></tr>
                @endforelse
            </table>
        </div>
    </div>
</x-app-layout>
