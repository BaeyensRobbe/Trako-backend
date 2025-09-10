<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\HabitCompletion;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HabitCompletionController extends Controller
{
    public function index(Habit $habit){
        $completions = $habit->completions()->get();

        return response()->json($completions, 200);
    }

    public function complete(Request $request, Habit $habit)
{
    // Use passed date or default to today
    $completedAt = $request->input('date') 
        ? Carbon::parse($request->input('date'))->startOfDay() 
        : Carbon::today()->startOfDay();

    $yesterday = $completedAt->copy()->subDay();

    // Check if already completed on this date
    $alreadyCompleted = $habit->completions()
        ->whereDate('completed_at', $completedAt)
        ->exists();

    if ($alreadyCompleted) {
        return response()->json(['message' => 'Habit already completed on this date'], 200);
    }

    // Create completion
    $completion = $habit->completions()->create([
        'completed_at' => $completedAt,
    ]);

    // Update streak only if marking today or yesterday
    if ($completedAt->isToday() || $completedAt->isYesterday()) {
        $habit->streak = ($habit->last_completed_at && $habit->last_completed_at->eq($yesterday))
            ? $habit->streak + 1
            : 1;

        $habit->last_completed_at = $completedAt;
        $habit->save();
    }

    return response()->json($completion, 201);
}

    public function uncomplete(Habit $habit)
    {
        $completion = $habit->completions()
            ->whereDate('completed_at', now()->toDateString())
            ->latest()
            ->first();

        if ($completion) {
            $completion->delete();
            return response()->json(['message' => 'Completion removed']);
        }

        return response()->json(['message' => 'No completion found'], 404);
    }
}
