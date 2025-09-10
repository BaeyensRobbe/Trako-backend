<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Habit;
use Carbon\Carbon;

class RecalculateHabitStreaks extends Command
{
    protected $signature = 'habits:recalculate-streaks';
    protected $description = 'Recalculate streaks for all habits';

    public function handle()
    {
        $habits = Habit::with('completions')->get();

        foreach ($habits as $habit) {
            $dates = $habit->completions
                ->sortByDesc('completed_at')
                ->pluck('completed_at')
                ->map(fn($d) => Carbon::parse($d)->startOfDay());

            $streak = 0;
            $previousDay = Carbon::today();

            foreach ($dates as $date) {
                if ($date->eq($previousDay)) {
                    $streak++;
                    $previousDay = $previousDay->subDay();
                } else {
                    break;
                }
            }

            $habit->streak = $streak;
            $habit->save();
        }

        $this->info('All habit streaks recalculated!');
    }
}
