<?php

namespace App\Http\Controllers;

use App\Models\Coach;

class CoachController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $request->validate(['q' => 'nullable|string|max:100']);

        $coaches = Coach::with('user')->get()->map(fn ($coach) => [
            'coach' => $coach,
            'stats' => $coach->computeStats(),
        ]);

        if ($request->filled('q')) {
            $term = \Illuminate\Support\Str::lower(trim($request->q));
            $coaches = $coaches->filter(fn ($item) => str_contains(
                \Illuminate\Support\Str::lower(
                    ($item['coach']->user->name ?? '').' '.$item['coach']->specialty
                ),
                $term
            ))->values();
        }

        return view('coaches.index', compact('coaches'));
    }

    public function show(Coach $coach)
    {
        $coach->load('user');

        return view('coaches.show', ['coach' => $coach, 'stats' => $coach->computeStats()]);
    }
}
