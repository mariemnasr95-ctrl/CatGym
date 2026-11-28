<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class DietPlan extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = [
        'user_id',
        'client_id',
        'coach_id',
        'title',
        'name',
        'goal',
        'description',
        'calories',
        'duration_days',
        'meals',
        'status',
    ];

    protected $casts = [
        'calories' => 'integer',
        'duration_days' => 'integer',
        'meals' => 'array',
    ];
}
