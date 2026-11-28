<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\GymClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        return view('admin.users', ['users' => User::orderBy('role')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'password' => 'required|string|min:8|max:100',
            'role' => 'required|in:client,coach',
            'specialty' => 'required_if:role,coach|nullable|string|max:100',
            'bio' => 'nullable|string|max:500',
            'monthly_salary' => 'nullable|numeric|min:0|max:100000',
        ]);

        if (User::where('email', $data['email'])->exists()) {
            return back()->withInput()->withErrors(['email' => 'This email is already used.']);
        }

        $user = new User();
        $user->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ])->save();

        if ($data['role'] === 'coach') {
            Coach::create([
                'user_id' => (string) $user->id,
                'specialty' => $data['specialty'],
                'bio' => $data['bio'] ?? null,
                'monthly_salary' => (float) ($data['monthly_salary'] ?? 0),
            ]);
        }

        return back()->with('success', ucfirst($data['role']).' account created.');
    }

    public function destroy(User $user)
    {
        abort_if((string) $user->id === (string) auth()->id() || $user->role === 'admin', 403);

        if ($user->role === 'coach') {
            $coach = Coach::forUser($user);
            if ($coach) {
                if (GymClass::whereIn('coach_id', Coach::idVariants($coach->id))->exists()) {
                    return back()->with('error', 'This coach still has classes. Delete them first.');
                }
                $coach->delete();
            }
        }

        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}
