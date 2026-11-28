<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\SalaryPayment;
use App\Models\Tip;

class CoachEarningsController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $coach = Coach::forUser($user) ?? abort(403);
        $uid = (string) $user->id;

        $payments = SalaryPayment::whereIn('coach_user_id', Coach::idVariants($uid))
            ->orderBy('paid_at', 'desc')
            ->get();
        $tips = Tip::whereIn('coach_user_id', Coach::idVariants($uid))
            ->orderBy('created_at', 'desc')
            ->get();

        $tipsByMonth = $tips->groupBy(function ($tip) {
            return $tip->created_at?->format('Y-m') ?? 'Unknown';
        })->map(fn ($group) => $group->sum('amount'));

        return view('coach.earnings', [
            'coach' => $coach,
            'payments' => $payments,
            'tips' => $tips,
            'tipsByMonth' => $tipsByMonth,
            'tipsMonth' => $tipsByMonth[now()->format('Y-m')] ?? 0,
            'tipsTotal' => $tips->sum('amount'),
            'paidYear' => $payments->filter(fn ($payment) =>
                $payment->paid_at?->year === now()->year
            )->sum('amount'),
        ]);
    }
}
