<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\SalaryPayment;
use Illuminate\Http\Request;

class AdminSalaryController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        abort_unless(preg_match('/^\d{4}-\d{2}$/', $month), 422);

        return view('admin.salaries', [
            'coaches' => Coach::with('user')->get(),
            'month' => $month,
            'paid' => SalaryPayment::where('month', $month)->pluck('coach_user_id')->map(fn ($v) => (string) $v)->all(),
            'history' => SalaryPayment::orderBy('paid_at', 'desc')->limit(30)->get(),
        ]);
    }

    public function update(Request $request, Coach $coach)
    {
        $data = $request->validate(['monthly_salary' => 'required|numeric|min:0|max:100000']);
        $coach->update(['monthly_salary' => (float) $data['monthly_salary']]);
        return back()->with('success', 'Salary updated.');
    }

    public function pay(Request $request, Coach $coach)
    {
        $data = $request->validate(['month' => ['required', 'regex:/^\d{4}-\d{2}$/']]);
        $uid = (string) $coach->user_id;

        if (SalaryPayment::where('coach_user_id', $uid)->where('month', $data['month'])->exists()) {
            return back()->with('error', 'Salary already paid for this month.');
        }

        SalaryPayment::create([
            'coach_id' => (string) $coach->id,
            'coach_user_id' => $uid,
            'month' => $data['month'],
            'amount' => (float) ($coach->monthly_salary ?? 0),
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Salary paid.');
    }
}
