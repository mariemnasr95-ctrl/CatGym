<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Users</h1>
        @if (session('success')) <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div> @endif
        @if ($errors->any()) <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ $errors->first() }}</div> @endif

        <form method="POST" action="{{ route('admin.users.store') }}"
              class="bg-white p-4 rounded shadow mb-6 grid md:grid-cols-3 gap-2">
            @csrf
            <h2 class="font-semibold md:col-span-3">Add a client or a coach</h2>
            <input name="name" class="border rounded" placeholder="Full name" value="{{ old('name') }}" required>
            <input type="email" name="email" class="border rounded" placeholder="Email" value="{{ old('email') }}" required>
            <input type="text" name="password" class="border rounded" placeholder="Temporary password (min 8)" required>
            <select name="role" class="border rounded">
                <option value="client" @selected(old('role') === 'client')>Client</option>
                <option value="coach" @selected(old('role') === 'coach')>Coach</option>
            </select>
            <p class="text-xs text-gray-500 md:col-span-2 self-center">
                The fields below are only needed when the role is <strong>Coach</strong>. Leave them empty for a client.
            </p>
            <input name="specialty" class="border rounded" placeholder="Specialty (coach only, e.g. Boxing)" value="{{ old('specialty') }}">
            <input type="number" step="0.01" name="monthly_salary" class="border rounded" placeholder="Monthly salary in TND (coach only)" value="{{ old('monthly_salary') }}">
            <input name="bio" class="border rounded" placeholder="Short bio (coach only)" value="{{ old('bio') }}">
            <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm md:col-span-3">Create account</button>
        </form>

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="w-full text-sm">
                @foreach ($users as $u)
                    <tr class="border-b">
                        <td class="p-3 font-medium">{{ $u->name }}</td>
                        <td class="p-3 text-gray-600">{{ $u->email }}</td>
                        <td class="p-3"><span class="text-xs bg-gray-200 rounded px-2 py-1">{{ $u->role }}</span></td>
                        <td class="p-3 text-right">
                            @if ($u->role !== 'admin' && (string) $u->id !== (string) auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Delete this user?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 underline">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
</x-app-layout>
