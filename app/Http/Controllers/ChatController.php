<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /* ---------- coach / client side ---------- */

    public function show()
    {
        $me = auth()->user();

        return view('chat.thread', [
            'title' => 'Chat with the administration',
            'backUrl' => route('dashboard'),
            'sendUrl' => route('chat.send'),
            'pollUrl' => route('chat.poll'),
            'initial' => $this->payload($me, $me),
        ]);
    }

    public function send(Request $request)
    {
        $me = auth()->user();

        return $this->store($request, $me, $me);
    }

    public function poll()
    {
        $me = auth()->user();

        return response()->json($this->payload($me, $me));
    }

    /* ---------- admin side ---------- */

    public function adminIndex()
    {
        $members = User::whereIn('role', ['coach', 'client'])->orderBy('name')->get();

        $last = ChatMessage::orderBy('created_at')->get()
            ->groupBy('thread_user_id')
            ->map(fn ($messages) => $messages->last());

        $members = $members->sortBy(function ($member) use ($last) {
            $message = $last[(string) $member->id] ?? null;

            return $message ? -($message->created_at?->timestamp ?? 0) : PHP_INT_MAX;
        })->values();

        return view('chat.admin-index', compact('members', 'last'));
    }

    public function adminThread(User $user)
    {
        $this->assertMember($user);

        return view('chat.thread', [
            'title' => 'Chat with '.$user->name.' ('.$user->role.')',
            'backUrl' => route('admin.chat.index'),
            'sendUrl' => route('admin.chat.send', $user),
            'pollUrl' => route('admin.chat.poll', $user),
            'initial' => $this->payload($user, auth()->user()),
        ]);
    }

    public function adminSend(Request $request, User $user)
    {
        $this->assertMember($user);

        return $this->store($request, $user, auth()->user());
    }

    public function adminPoll(User $user)
    {
        $this->assertMember($user);

        return response()->json($this->payload($user, auth()->user()));
    }

    /* ---------- helpers ---------- */

    private function assertMember(User $user): void
    {
        abort_unless(in_array($user->role, ['coach', 'client'], true), 404);
    }

    private function store(Request $request, User $threadUser, User $sender)
    {
        $data = $request->validate(['body' => 'required|string|max:2000']);

        ChatMessage::create([
            'thread_user_id' => (string) $threadUser->id,
            'sender_id' => (string) $sender->id,
            'sender_role' => $sender->role,
            'sender_name' => $sender->name,
            'body' => $data['body'],
        ]);

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : back();
    }

    private function payload(User $threadUser, User $viewer): array
    {
        return ChatMessage::where('thread_user_id', (string) $threadUser->id)
            ->orderBy('created_at')
            ->get()
            ->slice(-200)
            ->map(fn ($message) => [
                'mine' => (string) $message->sender_id === (string) $viewer->id,
                'name' => $message->sender_name,
                'body' => $message->body,
                'time' => $message->created_at?->format('d/m H:i'),
            ])
            ->values()
            ->all();
    }
}