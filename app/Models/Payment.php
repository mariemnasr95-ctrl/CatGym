<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Payment extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = ['user_id', 'subscription_id', 'plan_id', 'amount', 'method', 'paid_at'];

    protected $casts = ['amount' => 'float', 'paid_at' => 'datetime'];
}
