<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class SalaryPayment extends Model
{
    protected $connection = 'mongodb';
    protected $fillable = ['coach_id', 'coach_user_id', 'month', 'amount', 'paid_at'];
    protected $casts = ['amount' => 'float', 'paid_at' => 'datetime'];
}
