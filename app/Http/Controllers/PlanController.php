<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $active = null;
        if (auth()->check()) {
            $active = Subscription::where('user_id', (string) auth()->id())
                ->where('status', 'active')
                ->first();
        }

        return view('plans.index', [
            'plans' => Plan::orderBy('price')->get(),
            'active' => $active,
        ]);
    }

    public function subscribe(Request $request, Plan $plan)
    {
        $data = $request->validate(['method' => 'required|in:card,cash,transfer']);
        $userId = (string) auth()->id();

        if (Subscription::where('user_id', $userId)->where('status', 'active')->exists()) {
            return back()->with('error', 'You already have an active subscription.');
        }

        $subscription = Subscription::create([
            'user_id' => $userId,
            'plan_id' => (string) $plan->id,
            'plan_name' => $plan->name,
            'price' => $plan->price,
            'start_date' => now(),
            'end_date' => now()->addDays($plan->duration_days),
            'status' => 'active',
        ]);

        Payment::create([
            'user_id' => $userId,
            'subscription_id' => (string) $subscription->id,
            'plan_id' => (string) $plan->id,
            'amount' => $plan->price,
            'method' => $data['method'],
            'paid_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Subscription activated.');
    }

    public function cancel(Request $request, Subscription $subscription)
    {
        abort_unless($subscription->user_id === (string) auth()->id(), 403);

        $data = $request->validate([
            'cancel_reason' => 'required|in:too_expensive,moved_away,schedule,coach_left,other',
        ]);

        $subscription->update([
            'status' => 'cancelled',
            'cancel_reason' => $data['cancel_reason'],
            'cancelled_at' => now(),
        ]);

        return back()->with('success', 'Subscription cancelled.');
    }
}
