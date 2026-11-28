<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Coach;
use App\Models\Favorite;
use App\Models\GymClass;
use App\Models\Review;
use Illuminate\Http\Request;

class CoachClassController extends Controller
{
    private function coach(): Coach
    {
        return Coach::forUser(auth()->user()) ?? abort(403);
    }

    private function rules(): array
    {
        return [
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'category_id' => 'required|string',
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time' => 'required|date_format:H:i',
            'capacity' => 'required|integer|min:1|max:200',
            'price' => 'required|numeric|min:0|max:1000',
            'level' => 'required|in:beginner,intermediate,advanced',
        ];
    }

    private function own(GymClass $class): void
    {
        abort_unless((string) $class->coach_id === (string) $this->coach()->id, 403);
    }

    public function create()
    {
        return view('coach.classes.form', [
            'class' => null,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $category = Category::findOrFail($data['category_id']);

        GymClass::create(array_merge($data, [
            'category_id' => (string) $category->id,
            'coach_id' => (string) $this->coach()->id,
            'capacity' => (int) $data['capacity'],
            'price' => (float) $data['price'],
        ]));

        return redirect()->route('dashboard')->with('success', 'Class created.');
    }

    public function edit(GymClass $gymClass)
    {
        $this->own($gymClass);
        return view('coach.classes.form', [
            'class' => $gymClass,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, GymClass $gymClass)
    {
        $this->own($gymClass);
        $data = $request->validate($this->rules());
        $category = Category::findOrFail($data['category_id']);

        $gymClass->update(array_merge($data, [
            'category_id' => (string) $category->id,
            'capacity' => (int) $data['capacity'],
            'price' => (float) $data['price'],
        ]));

        return redirect()->route('dashboard')->with('success', 'Class updated.');
    }

    public function destroy(GymClass $gymClass)
    {
        $this->own($gymClass);
        $id = (string) $gymClass->id;
        Booking::where('gym_class_id', $id)->delete();
        Review::where('gym_class_id', $id)->delete();
        Favorite::where('gym_class_id', $id)->delete();
        $gymClass->delete();

        return redirect()->route('dashboard')->with('success', 'Class deleted.');
    }
}
