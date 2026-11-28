<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <a href="{{ route('classes.index') }}" class="text-sm underline">← All classes</a>

        @if (session('success')) <div class="bg-green-100 text-green-800 p-3 rounded my-4">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="bg-red-100 text-red-800 p-3 rounded my-4">{{ session('error') }}</div> @endif
        @if ($errors->any()) <div class="bg-red-100 text-red-800 p-3 rounded my-4">{{ $errors->first() }}</div> @endif

        <div class="bg-white p-6 rounded shadow mt-4">
            <span class="text-xs bg-gray-200 rounded px-2 py-1">{{ $class->category->name }}</span>
            <h1 class="text-2xl font-bold mt-2">{{ $class->title }}</h1>
            <p class="text-gray-600">
                <a href="{{ route('coaches.show', $class->coach) }}" class="underline">{{ $class->coach->user->name }}</a>
                · {{ ucfirst($class->level) }}
            </p>
            <p class="mt-1">{{ $class->day }} at {{ \Illuminate\Support\Str::limit($class->start_time, 5, '') }}</p>
            <p class="mt-3">{{ $class->description }}</p>
            <p class="font-bold mt-3">{{ number_format($class->price, 2) }} TND · {{ $class->seatsLeft() }} seats left</p>
            <p class="mt-1 text-sm">
                @if ($avg) ★ {{ $avg }} / 5 ({{ $reviews->count() }} reviews) @else No reviews yet @endif
            </p>

            @auth
                @if (auth()->user()->role === 'client')
                    <div class="flex gap-3 mt-4">
                        @if (!$hasBooked && $class->seatsLeft() > 0)
                            <form method="POST" action="{{ route('bookings.store', $class) }}">
                                @csrf
                                <button class="bg-gray-900 text-white rounded px-4 py-2 text-sm">Book</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('favorites.toggle', $class) }}">
                            @csrf
                            <button class="border rounded px-4 py-2 text-sm">
                                {{ $isFavorite ? '♥ Remove favorite' : '♡ Add to favorites' }}
                            </button>
                        </form>
                    </div>
                @endif
            @else
                <a href="{{ route('login') }}" class="underline text-sm block mt-4">Log in to book or review</a>
            @endauth
        </div>

        @auth
            @if (auth()->user()->role === 'client' && $hasBooked)
                <form method="POST" action="{{ route('reviews.store', $class) }}" class="bg-white p-6 rounded shadow mt-4">
                    @csrf
                    <h2 class="font-semibold mb-2">{{ $myReview ? 'Edit your review' : 'Leave a review' }}</h2>
                    <select name="stars" class="border rounded">
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected(old('stars', $myReview->stars ?? 5) == $i)>{{ $i }} ★</option>
                        @endfor
                    </select>
                    <textarea name="comment" rows="3" class="border rounded w-full mt-2" placeholder="Your comment">{{ old('comment', $myReview->comment ?? '') }}</textarea>
                    <button class="mt-2 bg-gray-900 text-white rounded px-4 py-2 text-sm">Save review</button>
                </form>
            @endif
        @endauth

        <h2 class="font-semibold mt-6 mb-2">Reviews</h2>
        @forelse ($reviews as $review)
            <div class="bg-white p-4 rounded shadow mb-2">
                <p class="text-sm"><strong>{{ $review->user_name }}</strong> · {{ $review->stars }} ★</p>
                @if ($review->comment) <p class="text-gray-700">{{ $review->comment }}</p> @endif
                @auth
                    @if ($review->user_id === (string) auth()->id())
                        <form method="POST" action="{{ route('reviews.destroy', $review) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-xs text-red-600 underline">Delete</button>
                        </form>
                    @endif
                @endauth
            </div>
        @empty
            <p class="text-sm text-gray-600">Be the first to review this class.</p>
        @endforelse
    </div>
</x-app-layout>
