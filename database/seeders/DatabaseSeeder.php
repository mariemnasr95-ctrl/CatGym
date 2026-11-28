<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coach;
use App\Models\GymClass;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [];
        foreach (['admin', 'coach', 'client'] as $role) {
            $users[$role] = User::forceCreate([
                'name' => ucfirst($role),
                'email' => "$role@catgym.test",
                'password' => bcrypt('password'),
                'role' => $role,
            ]);
        }

        $coach = Coach::create([
            'user_id' => $users['coach']->id,
            'specialty' => 'Fitness',
            'bio' => 'Certified coach with 8 years of experience.',
            'monthly_salary' => 1500,
        ]);

        $coaches = [$coach];
        foreach (['Sami Ben Ali' => 'Boxing', 'Leila Trabelsi' => 'Yoga'] as $name => $specialty) {
            $user = User::forceCreate([
                'name' => $name,
                'email' => strtolower(explode(' ', $name)[0]).'@catgym.test',
                'password' => bcrypt('password'),
                'role' => 'coach',
            ]);
            $coaches[] = Coach::create([
                'user_id' => $user->id,
                'specialty' => $specialty,
                'bio' => "$specialty coach, passionate about progress.",
                'monthly_salary' => 1500,
            ]);
        }

        $cats = [];
        foreach (['Yoga', 'Musculation', 'Cardio', 'Boxing'] as $name) {
            $cats[$name] = Category::create(['name' => $name]);
        }

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $levels = ['beginner', 'intermediate', 'advanced'];
        $i = 0;
        foreach ($cats as $name => $cat) {
            for ($k = 1; $k <= 3; $k++) {
                GymClass::create([
                    'title' => "$name session $k",
                    'description' => "A $name class for all motivated members.",
                    'category_id' => $cat->id,
                    'coach_id' => $coaches[$i % 3]->id,
                    'day' => $days[$i % 6],
                    'start_time' => sprintf('%02d:00', 8 + ($i * 2) % 12),
                    'capacity' => 10 + $k * 5,
                    'price' => 15 + $i * 3,
                    'level' => $levels[$i % 3],
                ]);
                $i++;
            }
        }

        $this->call(PlansSeeder::class);

        foreach (['Rent', 'Electricity & water', 'Equipment', 'Maintenance', 'Marketing'] as $name) {
            ExpenseCategory::create(['name' => $name]);
        }
    }
}
