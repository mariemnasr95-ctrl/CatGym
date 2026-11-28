<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\GymClass;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, GymClass $gymClass)
    {
        $data = $request->validate([
            'stars' => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:500',
        ]);

        $userId = (string) auth()->id();
        $classId = (string) $gymClass->id;

        abort_unless(
            Booking::where('user_id', $userId)->where('gym_class_id', $classId)->exists(),
            403
        );

        Review::updateOrCreate(
            ['user_id' => $userId, 'gym_class_id' => $classId],
            [
                'user_name' => auth()->user()->name,
                'stars' => $data['stars'],
                'comment' => $data['comment'] ?? null,
            ]
        );

        return back()->with('success', 'Review saved.');
    }

    public function destroy(Review $review)
    {
        abort_unless($review->user_id === (string) auth()->id(), 403);

        $review->delete();

        return back()->with('success', 'Review deleted.');
    }
}
