<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Habit;
use App\Models\HabitCompletion;
use Carbon\Carbon;

class AddYesterdaysCompletionToHabits extends Command
{

    protected $signature = 'habits:add-yesterdays-completion';
    protected $description = 'Add yesterday\'s completion to habits';


    public function handle()
    {
        $yesterday = Carbon::yesterday()->startOfDay();

        $habits = Habit::with('completions')->get();

        foreach ($habits as $habit) {
            $exists = $habit->completions()
            ->where('completed_at', $yesterday)
            ->exists();

            if (!$exists) {
                $habit->completions()->create([
                    'completed_at' => $yesterday,
                ]);
                $this->info('Added yesterday\'s completion to habit ID: ' . $habit->id);
            } else {
                $this->info('Already exists for habit ID: ' . $habit->id);
            }
        }
        $this->info('Done with adding yesterday\'s completions.');
    }
}
