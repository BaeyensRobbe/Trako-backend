<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HabitCompletion extends Model
{
    use HasFactory;

    protected $fillable = [
        'habit_id', 'completed_at'
    ];

    protected $dates = [
        'completed_at',
    ];

    public function habit()
    {
        return $this->belongsTo(Habit::class);
    }
}
