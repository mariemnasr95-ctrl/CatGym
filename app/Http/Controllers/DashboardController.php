<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Coach;
use App\Models\Consultation;
use App\Models\Favorite;
use App\Models\GymClass;
use App\Models\Subscription;
use App\Models\Tip;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'coach') {
            $coach = Coach::forUser($user) ?? abort(403);
            $counts = Booking::all()->groupBy('gym_class_id')->map->count();

            $myClasses = GymClass::with('category')
                ->whereIn('coach_id', Coach::idVariants($coach->id))
                ->get()
                ->each(fn ($class) => $class->booked =
                    $counts[(string) $class->id] ?? 0
                );

            $tips = Tip::whereIn('coach_user_id', Coach::idVariants($user->id))->get();
            $pending = Consultation::where('coach_id', (string) $coach->id)
                ->where('accuser_role', 'coach')
                ->where('status', 'pending')
                ->count();

            return view('coach.dashboard', [
                'coach' => $coach,
                'classes' => $myClasses,
                'pending' => $pending,
                'tipsMonth' => $tips->filter(fn ($tip) =>
                    $tip->created_at?->format('Y-m') === now()->format('Y-m')
                )->sum('amount'),
                'tipsTotal' => $tips->sum('amount'),
            ]);
        }

        $bookings = Booking::where('user_id', (string) auth()->id())
            ->orderBy('booked_at', 'desc')
            ->get();

        $classes = GymClass::with(['category', 'coach.user'])->get()
            ->keyBy(fn ($class) => (string) $class->id);

        $favorites = Favorite::where('user_id', (string) auth()->id())->get()
            ->map(fn ($favorite) => $classes[(string) $favorite->gym_class_id] ?? null)
            ->filter();

        $subscription = Subscription::where('user_id', (string) auth()->id())
            ->where('status', 'active')
            ->first();

        return view('dashboard', compact('bookings', 'classes', 'favorites', 'subscription'));
    }
}
