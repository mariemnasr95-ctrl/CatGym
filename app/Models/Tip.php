<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Tip extends Model
{
    protected $connection = 'mongodb';
    protected $fillable = ['client_id', 'client_name', 'coach_id', 'coach_user_id', 'amount', 'message', 'created_at'];
    protected $casts = ['amount' => 'float'];
}
