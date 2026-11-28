<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\DietPlan;
use App\Models\User;
use Illuminate\Http\Request;

class DietPlanController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $plans = DietPlan::orderBy('created_at', 'desc')->get();

        if ($user->role === 'client') {
            $plans = $plans->filter(fn (DietPlan $plan) =>
                in_array((string) $user->id, [
                    (string) ($plan->user_id ?? ''),
                    (string) ($plan->client_id ?? ''),
                ], true)
            );
        } elseif ($user->role === 'coach') {
            $plans = $plans->filter(fn (DietPlan $plan) =>
                (string) ($plan->coach_id ?? '') === (string) $user->id
            );
        }

        return view('diet.index', [
            'plans' => $plans->values(),
            'clients' => $this->clients(),
        ]);
    }

    public function show(DietPlan $dietPlan)
    {
        $user = auth()->user();
        $isOwner = in_array((string) $user->id, [
            (string) ($dietPlan->user_id ?? ''),
            (string) ($dietPlan->client_id ?? ''),
        ], true);
        $isCoach = $user->role === 'coach'
            && (string) ($dietPlan->coach_id ?? '') === (string) $user->id;

        abort_unless($user->role === 'admin' || $isOwner || $isCoach, 403);

        return view('diet.show', [
            'plan' => $dietPlan,
            'clients' => $this->clients(),
            'canEdit' => $isCoach,
        ]);
    }

    public function create()
    {
        return view('diet.form', ['plan' => null, 'clients' => $this->clients()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $client = $this->clientOrFail($data['client_id']);

        DietPlan::create([
            'client_id' => (string) $client->id,
            'coach_id' => (string) auth()->id(),
            'title' => $data['title'],
            'goal' => $data['goal'] ?? null,
            'description' => $data['description'] ?? null,
            'calories' => (int) $data['calories'],
            'duration_days' => (int) $data['duration_days'],
            'meals' => $this->parseMeals($data['meals']),
            'status' => $data['status'],
        ]);

        return redirect()->route('diet.index')->with('success', 'Diet plan created.');
    }

    public function edit(DietPlan $dietPlan)
    {
        $this->own($dietPlan);
        return view('diet.form', ['plan' => $dietPlan, 'clients' => $this->clients()]);
    }

    public function update(Request $request, DietPlan $dietPlan)
    {
        $this->own($dietPlan);
        $data = $request->validate($this->rules());
        $client = $this->clientOrFail($data['client_id']);

        $dietPlan->update([
            'client_id' => (string) $client->id,
            'title' => $data['title'],
            'goal' => $data['goal'] ?? null,
            'description' => $data['description'] ?? null,
            'calories' => (int) $data['calories'],
            'duration_days' => (int) $data['duration_days'],
            'meals' => $this->parseMeals($data['meals']),
            'status' => $data['status'],
        ]);

        return redirect()->route('diet.show', $dietPlan)->with('success', 'Diet plan updated.');
    }

    public function destroy(DietPlan $dietPlan)
    {
        $this->own($dietPlan);
        $dietPlan->delete();
        return redirect()->route('diet.index')->with('success', 'Diet plan deleted.');
    }

    private function rules(): array
    {
        return [
            'client_id' => 'required|string',
            'title' => 'required|string|max:100',
            'goal' => 'nullable|string|max:150',
            'description' => 'nullable|string|max:1000',
            'calories' => 'required|integer|min:500|max:6000',
            'duration_days' => 'required|integer|min:1|max:365',
            'status' => 'required|in:active,completed',
            'meals' => 'required|string|max:3000',
        ];
    }

    private function parseMeals(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $text))));
    }

    private function own(DietPlan $plan): void
    {
        abort_unless((string) ($plan->coach_id ?? '') === (string) auth()->id(), 403);
    }

    private function clientOrFail(string $id): User
    {
        return User::where('role', 'client')
            ->whereIn('_id', Coach::idVariants($id))
            ->firstOrFail();
    }

    private function clients()
    {
        return User::where('role', 'client')->orderBy('name')->get()
            ->keyBy(fn ($client) => (string) $client->id);
    }
}