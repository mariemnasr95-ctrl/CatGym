<?php

namespace Database\Seeders;

use App\Models\Coach;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\SalaryPayment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoFinanceSeeder extends Seeder
{
    public function run(): void
    {
        $ranges = [
            'Rent' => [1800, 1800],
            'Electricity & water' => [350, 550],
            'Equipment' => [100, 1200],
            'Maintenance' => [80, 400],
            'Marketing' => [150, 600],
        ];
        $cats = [];
        foreach ($ranges as $name => $range) {
            $cats[$name] = ExpenseCategory::firstOrCreate(['name' => $name]);
        }

        $plans = Plan::all();
        $client = User::where('role', 'client')->first();
        $coaches = Coach::all();
        if (!$client || $plans->isEmpty()) {
            $this->command->warn('Demo finance seeder needs at least one client and plan.');
            return;
        }

        $reasons = ['too_expensive', 'too_expensive', 'moved_away', 'schedule', 'coach_left', 'other'];
        $now = now();
        $pay = [];
        $exp = [];
        $sal = [];
        $subs = [];

        for ($i = 11; $i >= 0; $i--) {
            $start = now()->subMonths($i)->startOfMonth();
            $date = fn () => $start->copy()->addDays(mt_rand(0, 26))->setTime(mt_rand(8, 20), 0);

            for ($k = 0, $n = mt_rand(10, 20) + (11 - $i) * 2; $k < $n; $k++) {
                $p = $plans->random();
                $pay[] = [
                    'user_id' => (string) $client->id,
                    'subscription_id' => 'demo',
                    'plan_id' => (string) $p->id,
                    'amount' => (float) $p->price,
                    'method' => ['card', 'cash', 'transfer'][mt_rand(0, 2)],
                    'paid_at' => $date(),
                    'demo' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach ($ranges as $name => [$min, $max]) {
                $exp[] = [
                    'category_id' => (string) $cats[$name]->id,
                    'amount' => (float) mt_rand($min, $max),
                    'description' => 'Demo '.strtolower($name),
                    'spent_at' => $start->copy()->addDays(mt_rand(0, 27)),
                    'demo' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach ($coaches as $c) {
                $sal[] = [
                    'coach_id' => (string) $c->id,
                    'coach_user_id' => (string) $c->user_id,
                    'month' => $start->format('Y-m'),
                    'amount' => (float) ($c->monthly_salary ?: 1500),
                    'paid_at' => $start->copy()->addDays(27),
                    'demo' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            for ($k = 0, $n = mt_rand(1, 5); $k < $n; $k++) {
                $p = $plans->random();
                $subs[] = [
                    'user_id' => (string) $client->id,
                    'plan_id' => (string) $p->id,
                    'plan_name' => $p->name,
                    'price' => (float) $p->price,
                    'start_date' => $start->copy()->subDays(20),
                    'end_date' => $start->copy()->addDays(40),
                    'status' => 'cancelled',
                    'cancel_reason' => $reasons[array_rand($reasons)],
                    'cancelled_at' => $date(),
                    'demo' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($pay, 100) as $chunk) {
            Payment::insert($chunk);
        }
        Expense::insert($exp);
        SalaryPayment::insert($sal);
        Subscription::insert($subs);
    }
}
