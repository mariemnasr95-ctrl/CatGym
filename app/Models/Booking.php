<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Booking extends Model
{
    protected $connection = 'mongodb';
    protected $fillable = ['user_id', 'gym_class_id', 'booked_at'];

    public function user() { return $this->belongsTo(User::class); }
    public function gymClass() { return $this->belongsTo(GymClass::class); }
}

