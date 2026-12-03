<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Coach;
use App\Models\Favorite;
use App\Models\GymClass;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use MongoDB\BSON\ObjectId;

class GymClassController extends Controller
{
    public function show(GymClass $gymClass)
    {
        $gymClass->load(['category', 'coach.user']);
        $classId = (string) $gymClass->id;
        $userId = auth()->check() ? (string) auth()->id() : null;

        $reviews = Review::where('gym_class_id', $classId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('classes.show', [
            'class' => $gymClass,
            'reviews' => $reviews,
            'avg' => $reviews->count() ? round($reviews->avg('stars'), 1) : null,
            'isFavorite' => $userId && Favorite::where('user_id', $userId)->where('gym_class_id', $classId)->exists(),
            'hasBooked' => $userId && Booking::where('user_id', $userId)->where('gym_class_id', $classId)->exists(),
            'myReview' => $userId ? $reviews->firstWhere('user_id', $userId) : null,
        ]);
    }

    public function index(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'nullable|string',
            'coach_id' => 'nullable|string',
            'level' => 'nullable|in:beginner,intermediate,advanced',
            'day' => 'nullable|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'max_price' => 'nullable|numeric|min:0',
            'min_price' => 'nullable|numeric|min:0',
            'q' => 'nullable|string|max:100',
            'sort' => 'nullable|in:price,start_time,title,popular,coach_rating',
            'dir' => 'nullable|in:asc,desc',
            'available' => 'nullable|boolean',
        ]);

        $query = GymClass::with(['category', 'coach.user']);

        foreach (['category_id', 'coach_id'] as $field) {
            if (! empty($data[$field])) {
                $ids = [$data[$field]];

                if (preg_match('/^[a-f0-9]{24}$/i', $data[$field])) {
                    $ids[] = new ObjectId($data[$field]);
                }

                $query->whereIn($field, $ids);
            }
        }

        foreach (['level', 'day'] as $field) {
            if (! empty($data[$field])) {
                $query->where($field, $data[$field]);
            }
        }

        if (isset($data['max_price']) && $data['max_price'] !== '') {
            $query->where('price', '<=', (float) $data['max_price']);
        }

        if (isset($data['min_price']) && $data['min_price'] !== '') {
            $query->where('price', '>=', (float) $data['min_price']);
        }

        $counts = Booking::all()->groupBy('gym_class_id')->map->count();
        $reviewsByClass = Review::all()->groupBy('gym_class_id');
        $stars = [];
        foreach (GymClass::all() as $class) {
            foreach ($reviewsByClass[(string) $class->id] ?? [] as $review) {
                $stars[(string) $class->coach_id][] = $review->stars;
            }
        }

        $items = $query->get()->each(function ($class) use ($counts, $stars) {
            $class->booked = $counts[(string) $class->id] ?? 0;
            $coachStars = $stars[(string) $class->coach_id] ?? [];
            $class->coach_rating = $coachStars ? round(array_sum($coachStars) / count($coachStars), 1) : 0;
        });

        if (! empty($data['q'])) {
            $term = \Illuminate\Support\Str::lower(trim($data['q']));
            $items = $items->filter(fn ($class) => str_contains(
                \Illuminate\Support\Str::lower(
                    $class->title.' '.$class->description.' '.
                    ($class->category?->name ?? '').' '.($class->coach?->user?->name ?? '')
                ),
                $term
            ));
        }

        if ($request->boolean('available')) {
            $items = $items->filter(fn ($class) => $class->capacity - $class->booked > 0);
        }

        $sort = $data['sort'] ?? 'start_time';
        $key = match ($sort) {
            'popular' => 'booked',
            'coach_rating' => 'coach_rating',
            default => $sort,
        };
        $items = $items->sortBy(
            $key,
            SORT_REGULAR,
            ($data['dir'] ?? 'asc') === 'desc'
        )->values();

        $page = LengthAwarePaginator::resolveCurrentPage();
        $classes = new LengthAwarePaginator(
            $items->forPage($page, 9),
            $items->count(),
            9,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('classes.index', [
            'classes' => $classes,
            'categories' => Category::orderBy('name')->get(),
            'coaches' => Coach::with('user')->get(),
            'maxPrice' => (int) GymClass::max('price'),
        ]);
    }
}
