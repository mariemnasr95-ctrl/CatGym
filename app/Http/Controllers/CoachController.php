<?php

namespace App\Http\Controllers;

use App\Models\Coach;

class CoachController extends Controller
{
    public function index()
    {
        $coaches = Coach::with('user')->get()->map(fn ($coach) => [
            'coach' => $coach,
            'stats' => $coach->computeStats(),
        ]);

        return view('coaches.index', compact('coaches'));
    }

    public function show(Coach $coach)
    {
        $coach->load('user');

        return view('coaches.show', ['coach' => $coach, 'stats' => $coach->computeStats()]);
    }
}
