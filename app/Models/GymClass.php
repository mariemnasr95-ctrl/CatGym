<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class GymClass extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'gym_classes';
    protected $fillable = ['title','description','category_id','coach_id','day','start_time','capacity','price','level'];
    protected $casts = ['price' => 'float', 'capacity' => 'integer'];

    public function category() { return $this->belongsTo(Category::class); }
    public function coach() { return $this->belongsTo(Coach::class); }
    public function bookings() { return $this->hasMany(Booking::class); }
public function seatsLeft(): int
{
    return $this->capacity - Booking::where('gym_class_id', (string) $this->id)->count();
}
}
