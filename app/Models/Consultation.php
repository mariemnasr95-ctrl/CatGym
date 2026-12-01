<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Consultation extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = [
        'user_id', 'coach_id', 'accuser_role', 'subject', 'status',
        'outcome', 'note_to_accuser', 'note_to_accused', 'decided_by', 'decided_at',
    ];

    protected $casts = ['decided_at' => 'datetime'];

    public function accuserRole(): string
    {
        return $this->accuser_role ?: 'client';
    }

    /** 'admin', 'accuser', 'accused' or null */
    public function viewerRole(User $user): ?string
    {
        if ($user->role === 'admin') {
            return 'admin';
        }

        if ($user->role === 'client' && (string) $this->user_id === (string) $user->id) {
            return $this->accuserRole() === 'client' ? 'accuser' : 'accused';
        }

        if ($user->role === 'coach') {
            $coach = Coach::forUser($user);
            if ($coach && (string) $this->coach_id === (string) $coach->id) {
                return $this->accuserRole() === 'coach' ? 'accuser' : 'accused';
            }
        }

        return null;
    }

    public function isDecided(): bool
    {
        return $this->status === 'decided';
    }

    public function accusedHasNote(): bool
    {
        return $this->isDecided() && filled($this->note_to_accused);
    }

    public function canBeViewedBy(User $user): bool
    {
        return match ($this->viewerRole($user)) {
            'admin', 'accuser' => true,
            'accused' => $this->accusedHasNote(),
            default => false,
        };
    }
}