<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ExpenseCategory extends Model
{
    protected $connection = 'mongodb';
    protected $fillable = ['name'];
}
