<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;


class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'description', 'recurrence_type', 'interval', 'interval_value', 'weekdays', 'month_days', 'year_days', 'start_date', 'category', 'answer_type'
    ];

    protected $casts = [
        'weekdays' => 'array',
        'month_days' => 'array',
        'year_days' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function completions()
    {
        return $this->hasMany(HabitCompletion::class);
    }

     public function isDueToday(Carbon $date = null)
    {
        $date = $date ?? now();

        switch ($this->type) {
            case 'daily':
                $startDate = $this->start_date instanceof Carbon ? $this->start_date : Carbon::parse($this->start_date);
                $daysSinceStart = $startDate->diffInDays($date);
                return $daysSinceStart % $this->interval === 0;

            case 'weekly':
                $startDate = $this->start_date instanceof Carbon ? $this->start_date : Carbon::parse($this->start_date);
                $weeksSinceStart = $startDate->diffInWeeks($date);
                return $weeksSinceStart % $this->interval === 0;

            case 'custom':
                if ($this->weekdays) {
                    $today = strtolower($date->format('l')); // monday, tuesday
                    return in_array($today, $this->weekdays);
                }
                return false;

            default:
                return false;
        }
    }

    // Count completions in current period (day/week)
    public function completionsInPeriod(Carbon $date = null)
    {
        $date = $date ?? now();

        switch ($this->type) {
            case 'daily':
                return $this->completions()
                    ->whereDate('completed_at', $date->toDateString())
                    ->count();

            case 'weekly':
            case 'custom':
                $startOfWeek = $date->copy()->startOfWeek();
                $endOfWeek = $date->copy()->endOfWeek();
                return $this->completions()
                    ->whereBetween('completed_at', [$startOfWeek, $endOfWeek])
                    ->count();

            default:
                return 0;
        }
    }

    // Check if habit is completed for today/period
    public function isCompleted(Carbon $date = null)
    {
        return $this->completionsInPeriod($date) >= ($this->times_per_period ?? 1);
    }
}
