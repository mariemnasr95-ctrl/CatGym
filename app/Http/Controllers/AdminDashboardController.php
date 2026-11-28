<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Coach;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\GymClass;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Review;
use App\Models\SalaryPayment;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    private const REASONS = [
        'too_expensive' => 'Too expensive',
        'moved_away' => 'Moved away',
        'schedule' => "Schedule doesn't fit",
        'coach_left' => 'Coach left',
        'other' => 'Other',
    ];

    public function index(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer|between:2020,2100',
            'month' => 'nullable|integer|between:1,12',
        ]);
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);

        $pay = Payment::all();
        $exp = Expense::all();
        $sal = SalaryPayment::all();
        $cats = ExpenseCategory::all()->keyBy(fn ($c) => (string) $c->id);
        $plans = Plan::all()->keyBy(fn ($p) => (string) $p->id);

        $in = fn ($coll, $field, $y, $m = null) => $coll->filter(fn ($r) =>
            $r->{$field} && $r->{$field}->year === $y && ($m === null || $r->{$field}->month === $m));

        $monthExpenses = fn ($y, $m) =>
            $in($exp, 'spent_at', $y, $m)->sum('amount') + $in($sal, 'paid_at', $y, $m)->sum('amount');
        $monthRevenue = fn ($y, $m) => $in($pay, 'paid_at', $y, $m)->sum('amount');

        $byCategory = function ($y, $m) use ($in, $exp, $sal, $cats) {
            $out = [];
            foreach ($in($exp, 'spent_at', $y, $m) as $e) {
                $name = $cats[(string) $e->category_id]->name ?? 'Other';
                $out[$name] = ($out[$name] ?? 0) + $e->amount;
            }
            $salary = $in($sal, 'paid_at', $y, $m)->sum('amount');
            if ($salary) {
                $out['Salaries'] = $salary;
            }
            return $out;
        };

        $revenue = [];
        $expenses = [];
        $net = [];
        for ($m = 1; $m <= 12; $m++) {
            $r = $monthRevenue($year, $m);
            $e = $monthExpenses($year, $m);
            $revenue[] = round($r, 2);
            $expenses[] = round($e, 2);
            $net[] = round($r - $e, 2);
        }

        $cur = $byCategory($year, $month);
        $prevDate = Carbon::create($year, $month, 1)->subMonth();
        $prev = $byCategory($prevDate->year, $prevDate->month);

        $byPlan = [];
        foreach ($in($pay, 'paid_at', $year) as $p) {
            $name = $plans[(string) $p->plan_id]->name ?? 'Other';
            $byPlan[$name] = ($byPlan[$name] ?? 0) + $p->amount;
        }

        $counts = Booking::all()->groupBy('gym_class_id')->map->count();
        $classes = GymClass::all();
        $occupancy = $classes->map(fn ($c) => [
            'label' => $c->title,
            'pct' => $c->capacity ? round(($counts[(string) $c->id] ?? 0) / $c->capacity * 100) : 0,
        ])->sortBy('pct')->values();

        $cancelled = Subscription::where('status', 'cancelled')->get()
            ->filter(fn ($s) => $s->cancelled_at && $s->cancelled_at->year === $year);
        $reasons = [];
        foreach (self::REASONS as $key => $label) {
            $group = $cancelled->where('cancel_reason', $key);
            $reasons[] = ['label' => $label, 'count' => $group->count(), 'lost' => round($group->sum('price'), 2)];
        }

        $coachRows = Coach::with('user')->get()->map(function ($coach) use ($classes, $counts, $sal, $year) {
            $mine = $classes->filter(fn ($c) => (string) $c->coach_id === (string) $coach->id);
            $ids = $mine->map(fn ($c) => (string) $c->id)->all();
            $reviews = $ids ? Review::whereIn('gym_class_id', $ids)->get() : collect();
            return [
                'name' => $coach->user->name ?? '?',
                'bookings' => $mine->sum(fn ($c) => $counts[(string) $c->id] ?? 0),
                'value' => $mine->sum(fn ($c) => ($counts[(string) $c->id] ?? 0) * $c->price),
                'salary' => $sal->filter(fn ($s) => (string) $s->coach_user_id === (string) $coach->user_id
                    && $s->paid_at && $s->paid_at->year === $year)->sum('amount'),
                'rating' => $reviews->count() ? round($reviews->avg('stars'), 1) : null,
            ];
        });

        $curRev = $monthRevenue($year, $month);
        $curExp = $monthExpenses($year, $month);
        $prevExp = $monthExpenses($prevDate->year, $prevDate->month);
        $label = Carbon::create($year, $month, 1)->format('F Y');
        $insights = [sprintf(
            'Net result %s: %s TND (revenue %s, expenses %s).',
            $label,
            number_format($curRev - $curExp, 0),
            number_format($curRev, 0),
            number_format($curExp, 0)
        )];

        if ($prevExp > 0) {
            $pct = round(($curExp - $prevExp) / $prevExp * 100);
            $diffs = [];
            foreach ($cur as $name => $value) {
                $diffs[$name] = $value - ($prev[$name] ?? 0);
            }
            arsort($diffs);
            $top = array_key_first($diffs);
            $insights[] = sprintf(
                'Expenses %s %d%% vs last month%s.',
                $pct >= 0 ? 'rose' : 'fell',
                abs($pct),
                $top && reset($diffs) > 0
                    ? sprintf(', mainly %s (+%s TND)', $top, number_format(reset($diffs), 0))
                    : ''
            );
        }

        $monthCancelled = $cancelled->filter(fn ($s) =>
            $s->cancelled_at && $s->cancelled_at->year === $year && $s->cancelled_at->month === $month);
        if ($monthCancelled->count()) {
            $topReason = collect($monthCancelled->groupBy('cancel_reason')->map->count())->sortDesc();
            $insights[] = sprintf(
                '%d subscription(s) cancelled this month, most for "%s".',
                $monthCancelled->count(),
                self::REASONS[$topReason->keys()->first()] ?? 'other'
            );
        }
        if ($low = $occupancy->first()) {
            $insights[] = sprintf('Lowest occupancy: %s at %d%% capacity.', $low['label'], $low['pct']);
        }

        return view('admin.dashboard', [
            'year' => $year,
            'month' => $month,
            'label' => $label,
            'insights' => $insights,
            'kpi' => [
                'revenue' => $curRev,
                'expenses' => $curExp,
                'net' => $curRev - $curExp,
                'active' => Subscription::where('status', 'active')->count(),
            ],
            'reasons' => $reasons,
            'coachRows' => $coachRows,
            'chart' => [
                'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'revenue' => $revenue,
                'expenses' => $expenses,
                'net' => $net,
                'catLabels' => array_keys($cur),
                'catValues' => array_map(fn ($v) => round($v, 2), array_values($cur)),
                'planLabels' => array_keys($byPlan),
                'planValues' => array_map(fn ($v) => round($v, 2), array_values($byPlan)),
                'occLabels' => $occupancy->pluck('label'),
                'occValues' => $occupancy->pluck('pct'),
                'reasonLabels' => collect($reasons)->pluck('label'),
                'reasonCounts' => collect($reasons)->pluck('count'),
            ],
        ]);
    }
}
