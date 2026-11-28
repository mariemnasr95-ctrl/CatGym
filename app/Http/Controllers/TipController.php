<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Coach;
use App\Models\Tip;
use Illuminate\Http\Request;

class TipController extends Controller
{
    public function store(Request $request, Coach $coach)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1|max:500',
            'message' => 'nullable|string|max:200',
        ]);

        $classIds = $coach->classIds();
        $hasBooked = $classIds
            && Booking::where('user_id', (string) auth()->id())
                ->whereIn('gym_class_id', $classIds)
                ->exists();

        if (! $hasBooked) {
            return back()->with('error', 'You can tip a coach after booking one of their classes.');
        }

        Tip::create([
            'client_id' => (string) auth()->id(),
            'client_name' => auth()->user()->name,
            'coach_id' => (string) $coach->id,
            'coach_user_id' => (string) $coach->user_id,
            'amount' => (float) $data['amount'],
            'message' => $data['message'] ?? null,
        ]);

        return back()->with('success', 'Tip sent. Thank you!');
    }
}
