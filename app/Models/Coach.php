<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\BSON\ObjectId;

class Coach extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = ['user_id', 'specialty', 'bio', 'photo', 'monthly_salary'];
    protected $casts = ['monthly_salary' => 'float'];

    public static function idVariants($id): array
    {
        $id = (string) $id;
        return preg_match('/^[a-f0-9]{24}$/i', $id) ? [$id, new ObjectId($id)] : [$id];
    }

    public static function forUser($user): ?self
    {
        return static::whereIn('user_id', static::idVariants($user->id))->first();
    }

    public function classIds(): array
    {
        return GymClass::whereIn('coach_id', static::idVariants($this->id))->get()
            ->map(fn ($class) => (string) $class->id)
            ->all();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classes()
    {
        return $this->hasMany(GymClass::class);
    }

    public function computeStats(): array
    {
        $classes = GymClass::with('category')->get()
            ->filter(fn ($class) => (string) $class->coach_id === (string) $this->id);

        $ids = $classes->map(fn ($class) => (string) $class->id)->values()->all();
        $reviews = $ids ? Review::whereIn('gym_class_id', $ids)->get() : collect();

        return [
            'classes' => $classes->values(),
            'avg' => $reviews->count() ? round($reviews->avg('stars'), 1) : null,
            'count' => $reviews->count(),
        ];
    }
}
