<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\User;
use Illuminate\Http\Request;
use MongoDB\BSON\ObjectId;

class ConsultationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Consultation::query();

        if ($user->role === 'client') {
            $query->where('user_id', (string) $user->id);
        } elseif ($user->role === 'coach') {
            $coach = $this->coachForUser($user->id);
            $query->where('coach_id', $coach ? (string) $coach->id : null);
        } else {
            abort(403);
        }

        $consultations = $query->orderBy('updated_at', 'desc')->get();
        $coaches = Coach::with('user')->get()->keyBy(fn ($coach) => (string) $coach->id);
        $clients = User::whereIn('role', ['client'])->get()->keyBy(fn ($client) => (string) $client->id);

        return view('consultations.index', compact('consultations', 'coaches', 'clients'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'coach_id' => 'required|string',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        $coachQuery = Coach::query();
        if (preg_match('/^[a-f0-9]{24}$/i', $data['coach_id'])) {
            $coachQuery->whereIn('_id', [$data['coach_id'], new ObjectId($data['coach_id'])]);
        } else {
            $coachQuery->where('_id', $data['coach_id']);
        }
        $coach = $coachQuery->firstOrFail();

        $consultation = Consultation::create([
            'user_id' => (string) auth()->id(),
            'coach_id' => (string) $coach->id,
            'subject' => $data['subject'],
            'status' => 'pending',
        ]);

        ConsultationMessage::create([
            'consultation_id' => (string) $consultation->id,
            'user_id' => (string) auth()->id(),
            'user_name' => auth()->user()->name,
            'message' => $data['message'],
        ]);

        return redirect()->route('consultations.show', $consultation)->with('success', 'Consultation created.');
    }

    public function show(Consultation $consultation)
    {
        $this->authorizeParticipant($consultation);

        $coach = Coach::with('user')->get()
            ->first(fn ($item) => (string) $item->id === (string) $consultation->coach_id);
        $client = User::all()
            ->first(fn ($item) => (string) $item->id === (string) $consultation->user_id);
        $messages = ConsultationMessage::where('consultation_id', (string) $consultation->id)
            ->orderBy('created_at')
            ->get();

        return view('consultations.show', compact('consultation', 'coach', 'client', 'messages'));
    }

    public function updateStatus(Request $request, Consultation $consultation)
    {
        $this->authorizeCoach($consultation);

        $data = $request->validate([
            'status' => 'required|in:pending,in_progress,closed',
        ]);

        $consultation->update(['status' => $data['status']]);

        return back()->with('success', 'Consultation status updated.');
    }

    public function message(Request $request, Consultation $consultation)
    {
        $this->authorizeParticipant($consultation);

        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        ConsultationMessage::create([
            'consultation_id' => (string) $consultation->id,
            'user_id' => (string) auth()->id(),
            'user_name' => auth()->user()->name,
            'message' => $data['message'],
        ]);

        $consultation->touch();

        return back()->with('success', 'Message sent.');
    }

    private function authorizeParticipant(Consultation $consultation): void
    {
        $user = auth()->user();
        $isClient = $user->role === 'client' && $consultation->user_id === (string) $user->id;
        $coach = $user->role === 'coach' ? $this->coachForUser($user->id) : null;
        $isCoach = $coach && $consultation->coach_id === (string) $coach->id;

        abort_unless($isClient || $isCoach, 403);
    }

    private function authorizeCoach(Consultation $consultation): void
    {
        $user = auth()->user();
        $coach = $user->role === 'coach' ? $this->coachForUser($user->id) : null;

        abort_unless($coach && $consultation->coach_id === (string) $coach->id, 403);
    }

    private function coachForUser(string $userId): ?Coach
    {
        return Coach::all()->first(
            fn ($coach) => (string) $coach->user_id === $userId
        );
    }
}
