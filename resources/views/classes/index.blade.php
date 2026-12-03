<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Classes</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ $errors->first() }}</div>
        @endif

        @if (session('success')) <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div> @endif

        <form method="GET" class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6 bg-white p-4 rounded shadow">
            <input type="text" name="q" value="{{ request('q') }}" maxlength="100"
                   placeholder="Search by title, coach or category..."
                   class="border rounded px-3 py-2 col-span-2 md:col-span-4">

            <select name="category_id" class="border rounded">
                <option value="">All categories</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>

            <select name="coach_id" class="border rounded">
                <option value="">All coaches</option>
                @foreach ($coaches as $c)
                    <option value="{{ $c->id }}" @selected(request('coach_id') == $c->id)>{{ $c->user->name }}</option>
                @endforeach
            </select>

            <select name="level" class="border rounded">
                <option value="">All levels</option>
                @foreach (['beginner','intermediate','advanced'] as $l)
                    <option value="{{ $l }}" @selected(request('level') == $l)>{{ ucfirst($l) }}</option>
                @endforeach
            </select>

            <select name="day" class="border rounded">
                <option value="">Any day</option>
                @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d)
                    <option value="{{ $d }}" @selected(request('day') == $d)>{{ $d }}</option>
                @endforeach
            </select>

            <div class="col-span-2">
                <label class="text-sm">Min price: <span id="minLabel">{{ request('min_price', 0) }}</span> TND</label>
                <input type="range" id="minR" name="min_price" min="0" max="{{ $maxPrice }}"
                       value="{{ request('min_price', 0) }}" class="w-full"
                       oninput="if (+this.value > +maxR.value) this.value = maxR.value; minLabel.textContent = this.value">
            </div>

            <div class="col-span-2">
                <label class="text-sm">Max price: <span id="priceLabel">{{ request('max_price', $maxPrice) }}</span> TND</label>
                <input type="range" id="maxR" name="max_price" min="0" max="{{ $maxPrice }}"
                       value="{{ request('max_price', $maxPrice) }}" class="w-full"
                       oninput="if (+this.value < +minR.value) this.value = minR.value; priceLabel.textContent = this.value">
            </div>

            <select name="sort" class="border rounded">
                <option value="start_time" @selected(request('sort') == 'start_time')>Sort by time</option>
                <option value="price" @selected(request('sort') == 'price')>Sort by price</option>
                <option value="title" @selected(request('sort') == 'title')>Sort by title</option>
                <option value="popular" @selected(request('sort') == 'popular')>Most booked</option>
                <option value="coach_rating" @selected(request('sort') == 'coach_rating')>Coach rating</option>
            </select>

            <select name="dir" class="border rounded">
                <option value="asc" @selected(request('dir') == 'asc')>Ascending</option>
                <option value="desc" @selected(request('dir') == 'desc')>Descending</option>
            </select>

            <label class="flex items-center gap-2 text-sm col-span-2">
                <input type="checkbox" name="available" value="1" @checked(request('available'))>
                Only classes with seats left
            </label>

            <button class="bg-gray-900 text-white rounded px-4 py-2 col-span-2 md:col-span-4">Apply</button>
        </form>

        <div class="grid md:grid-cols-3 gap-4">
            @forelse ($classes as $class)
                <div class="bg-white p-4 rounded shadow">
                    <span class="text-xs bg-gray-200 rounded px-2 py-1">{{ $class->category->name }}</span>
                    <h2 class="font-semibold mt-2">
                        <a href="{{ route('classes.show', $class) }}" class="hover:underline">{{ $class->title }}</a>
                    </h2>
                    <p class="text-sm text-gray-600">
                        <a href="{{ route('coaches.show', $class->coach) }}" class="underline">{{ $class->coach->user->name }}</a>
                        · {{ ucfirst($class->level) }}
                    </p>
                    <p class="text-sm">{{ $class->day }} at {{ \Illuminate\Support\Str::limit($class->start_time, 5, '') }}</p>
                    <p class="font-bold mt-2">{{ number_format($class->price, 2) }} TND</p>

                    <p class="text-sm mt-1">{{ $class->seatsLeft() }} seats left</p>

                    @auth
                        @if (auth()->user()->role === 'client')
                            @if ($class->seatsLeft() > 0)
                                <form method="POST" action="{{ route('bookings.store', $class) }}">
                                    @csrf
                                    <button class="mt-2 bg-gray-900 text-white rounded px-3 py-1 text-sm">Book</button>
                                </form>
                            @else
                                <span class="text-xs text-red-600">Full</span>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-sm underline">Log in to book</a>
                    @endauth
                </div>
            @empty
                <p>No classes match your filters.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $classes->links() }}</div>
    </div>
</x-app-layout>