<?php

namespace App\Http\Controllers;

use App\Models\{Booking, GymClass};
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(GymClass $gymClass)
    {
        $user = auth()->user();

        if ($gymClass->seatsLeft() <= 0) {
            return back()->with('error', 'This class is full.');
        }
        if (Booking::where('user_id', (string) $user->id)->where('gym_class_id', (string) $gymClass->id)->exists()) {
            return back()->with('error', 'You already booked this class.');
        }

        Booking::create([
            'user_id' => (string) $user->id,
            'gym_class_id' => (string) $gymClass->id,
            'booked_at' => now(),
        ]);

        return back()->with('success', 'Booking confirmed.');
    }

    public function destroy(Booking $booking)
    {
        abort_unless($booking->user_id === (string) auth()->id(), 403);
        $booking->delete();
        return back()->with('success', 'Booking cancelled.');
    }
}