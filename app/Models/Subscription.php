<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Subscription extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = [
        'user_id', 'plan_id', 'plan_name', 'price',
        'start_date', 'end_date', 'status', 'cancel_reason', 'cancelled_at',
    ];

    protected $casts = [
        'price' => 'float',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'cancelled_at' => 'datetime',
    ];
}
