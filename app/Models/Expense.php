<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Expense extends Model
{
    protected $connection = 'mongodb';
    protected $fillable = ['category_id', 'amount', 'description', 'spent_at'];
    protected $casts = ['amount' => 'float', 'spent_at' => 'datetime'];
}
