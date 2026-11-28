<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlansSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['name' => 'Monthly', 'duration_days' => 30, 'price' => 60, 'description' => 'Unlimited access for 1 month.'],
            ['name' => 'Quarterly', 'duration_days' => 90, 'price' => 160, 'description' => '3 months, save 10%.'],
            ['name' => 'Yearly', 'duration_days' => 365, 'price' => 540, 'description' => '12 months, best value.'],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['name' => $plan['name']], $plan);
        }
    }
}
