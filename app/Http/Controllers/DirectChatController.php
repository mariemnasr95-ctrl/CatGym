<?php

namespace App\Http\Controllers;

use App\Models\DirectMessage;
use App\Models\User;
use Illuminate\Http\Request;

class DirectChatController extends Controller
{
    /** List of people I can chat with (coach sees clients, client sees coaches). */
    public function index()
    {
        $me = auth()->user();
        $otherRole = $me->role === 'coach' ? 'client' : 'coach';
        $myKey = $me->role === 'coach' ? 'coach_user_id' : 'client_user_id';
        $otherKey = $me->role === 'coach' ? 'client_user_id' : 'coach_user_id';

        $people = User::where('role', $otherRole)->orderBy('name')->get();

        $last = DirectMessage::where($myKey, (string) $me->id)
            ->orderBy('created_at')
            ->get()
            ->groupBy($otherKey)
            ->map(fn ($messages) => $messages->last());

        // people I already talk to first (most recent on top)
        $people = $people->sortBy(function ($person) use ($last) {
            $message = $last[(string) $person->id] ?? null;

            return $message ? -($message->created_at?->timestamp ?? 0) : PHP_INT_MAX;
        })->values();

        return view('chat.direct-index', compact('people', 'last'));
    }

    public function show(User $user)
    {
        $this->assertPair($user);

        return view('chat.thread', [
            'title' => 'Chat with '.$user->name.' ('.$user->role.')',
            'backUrl' => route('direct.index'),
            'sendUrl' => route('direct.send', $user),
            'pollUrl' => route('direct.poll', $user),
            'initial' => $this->payload($user),
        ]);
    }

    public function poll(User $user)
    {
        $this->assertPair($user);

        return response()->json($this->payload($user));
    }

    public function send(Request $request, User $user)
    {
        $this->assertPair($user);

        $data = $request->validate(['body' => 'required|string|max:2000']);
        [$coachId, $clientId] = $this->ids($user);

        DirectMessage::create([
            'coach_user_id' => $coachId,
            'client_user_id' => $clientId,
            'sender_id' => (string) auth()->id(),
            'sender_name' => auth()->user()->name,
            'body' => $data['body'],
        ]);

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : back();
    }

    /* ---------- helpers ---------- */

    /** Only coach <-> client is allowed (not coach-coach, not client-client). */
    private function assertPair(User $other): void
    {
        $me = auth()->user();

        abort_unless(
            ($me->role === 'coach' && $other->role === 'client')
            || ($me->role === 'client' && $other->role === 'coach'),
            404
        );
    }

    /** @return array{0:string,1:string} [coach user id, client user id] */
    private function ids(User $other): array
    {
        $me = auth()->user();

        return $me->role === 'coach'
            ? [(string) $me->id, (string) $other->id]
            : [(string) $other->id, (string) $me->id];
    }

    private function payload(User $other): array
    {
        [$coachId, $clientId] = $this->ids($other);

        return DirectMessage::where('coach_user_id', $coachId)
            ->where('client_user_id', $clientId)
            ->orderBy('created_at')
            ->get()
            ->slice(-200)
            ->map(fn ($message) => [
                'mine' => (string) $message->sender_id === (string) auth()->id(),
                'name' => $message->sender_name,
                'body' => $message->body,
                'time' => $message->created_at?->format('d/m H:i'),
            ])
            ->values()
            ->all();
    }
}