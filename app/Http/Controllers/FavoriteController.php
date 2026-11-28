<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\GymClass;

class FavoriteController extends Controller
{
    public function toggle(GymClass $gymClass)
    {
        $userId = (string) auth()->id();
        $classId = (string) $gymClass->id;

        $favorite = Favorite::where('user_id', $userId)
            ->where('gym_class_id', $classId)
            ->first();

        if ($favorite) {
            $favorite->delete();

            return back()->with('success', 'Removed from favorites.');
        }

        Favorite::create(['user_id' => $userId, 'gym_class_id' => $classId]);

        return back()->with('success', 'Added to favorites.');
    }
}
