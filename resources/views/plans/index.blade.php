<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Plans</h1>

        @if (session('error')) <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div> @endif
        @if ($errors->any()) <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ $errors->first() }}</div> @endif

        <div class="grid md:grid-cols-3 gap-4">
            @foreach ($plans as $plan)
                <div class="bg-white p-6 rounded shadow">
                    <h2 class="text-lg font-semibold">{{ $plan->name }}</h2>
                    <p class="text-3xl font-bold mt-2">{{ number_format($plan->price, 0) }} <span class="text-base font-normal">TND</span></p>
                    <p class="text-sm text-gray-600 mt-1">{{ $plan->duration_days }} days</p>
                    <p class="mt-3 text-sm">{{ $plan->description }}</p>

                    @auth
                        @if (auth()->user()->role === 'client')
                            @if ($active)
                                <p class="mt-4 text-xs text-gray-500">You already have an active plan.</p>
                            @else
                                <form method="POST" action="{{ route('plans.subscribe', $plan) }}" class="mt-4">
                                    @csrf
                                    <select name="method" class="border rounded text-sm w-full mb-2">
                                        <option value="card">Card</option>
                                        <option value="cash">Cash</option>
                                        <option value="transfer">Bank transfer</option>
                                    </select>
                                    <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm w-full">Subscribe</button>
                                </form>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="underline text-sm block mt-4">Log in to subscribe</a>
                    @endauth
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
