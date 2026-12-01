<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Consultation::query();

        if ($user->role === 'client') {
            $query->where('user_id', (string) $user->id);
        } elseif ($user->role === 'coach') {
            $coach = Coach::forUser($user);
            $query->where('coach_id', $coach ? (string) $coach->id : null);
        }

        $consultations = $query->orderBy('updated_at', 'desc')->get()
            ->filter(fn ($consultation) => $consultation->canBeViewedBy($user))
            ->values();

        if ($user->role === 'admin') {
            $consultations = $consultations
                ->sortBy(fn ($consultation) => $consultation->status === 'pending' ? 0 : 1)
                ->values();
        }

        $coaches = Coach::with('user')->get()->keyBy(fn ($coach) => (string) $coach->id);
        $clients = User::where('role', 'client')->get()->keyBy(fn ($client) => (string) $client->id);

        return view('consultations.index', compact('consultations', 'coaches', 'clients'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ];
        $rules[$user->role === 'coach' ? 'client_id' : 'coach_id'] = 'required|string';
        $data = $request->validate($rules);

        if ($user->role === 'client') {
            $coach = Coach::whereIn('_id', Coach::idVariants($data['coach_id']))->firstOrFail();
            $clientId = (string) $user->id;
            $coachId = (string) $coach->id;
            $accuserRole = 'client';
        } else {
            $coach = Coach::forUser($user);
            abort_unless($coach, 403);
            $client = User::whereIn('_id', Coach::idVariants($data['client_id']))
                ->where('role', 'client')
                ->firstOrFail();
            $clientId = (string) $client->id;
            $coachId = (string) $coach->id;
            $accuserRole = 'coach';
        }

        $consultation = Consultation::create([
            'user_id' => $clientId,
            'coach_id' => $coachId,
            'accuser_role' => $accuserRole,
            'subject' => $data['subject'],
            'status' => 'pending',
        ]);

        ConsultationMessage::create([
            'consultation_id' => (string) $consultation->id,
            'user_id' => (string) $user->id,
            'user_name' => $user->name,
            'message' => $data['message'],
        ]);

        return redirect()->route('consultations.show', $consultation)
            ->with('success', 'Your report was sent to the administration.');
    }

    public function show(Consultation $consultation)
    {
        $user = auth()->user();
        abort_unless($consultation->canBeViewedBy($user), 403);

        $role = $consultation->viewerRole($user);

        if ($role === 'accused') {
            return view('consultations.show', ['consultation' => $consultation, 'role' => $role]);
        }

        $coach = Coach::with('user')->get()
            ->first(fn ($item) => (string) $item->id === (string) $consultation->coach_id);
        $client = User::all()
            ->first(fn ($item) => (string) $item->id === (string) $consultation->user_id);
        $messages = ConsultationMessage::where('consultation_id', (string) $consultation->id)
            ->orderBy('created_at')
            ->get();

        return view('consultations.show', compact('consultation', 'role', 'coach', 'client', 'messages'));
    }

    public function message(Request $request, Consultation $consultation)
    {
        $user = auth()->user();
        abort_unless($consultation->viewerRole($user) === 'accuser', 403);
        abort_if($consultation->isDecided(), 403);

        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        ConsultationMessage::create([
            'consultation_id' => (string) $consultation->id,
            'user_id' => (string) $user->id,
            'user_name' => $user->name,
            'message' => $data['message'],
        ]);

        $consultation->touch();

        return back()->with('success', 'Details added.');
    }

    public function decide(Request $request, Consultation $consultation)
    {
        $data = $request->validate([
            'outcome' => 'required|in:upheld,dismissed',
            'note_to_accuser' => 'required|string|max:2000',
            'note_to_accused' => 'nullable|string|max:2000',
        ]);

        $consultation->update([
            'status' => 'decided',
            'outcome' => $data['outcome'],
            'note_to_accuser' => $data['note_to_accuser'],
            'note_to_accused' => $data['note_to_accused'] ?? null,
            'decided_by' => (string) auth()->id(),
            'decided_at' => now(),
        ]);

        return back()->with('success', 'Decision saved.');
    }
}