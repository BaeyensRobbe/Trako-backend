<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HabitController extends Controller
{

public function index(Request $request)
{
    $user = auth()->user();

    // Optional: allow passing a date to check 'done' for that day
    $selectedDate = $request->input('date') 
        ? \Carbon\Carbon::parse($request->input('date'))->startOfDay() 
        : \Carbon\Carbon::today()->startOfDay();

    // Load habits with all completions
    $habits = $user->habits()->with('completions')->get();

    // Add `done` boolean and `streak` dynamically
    $habits->each(function ($habit) use ($selectedDate) {
        // Convert completions to Carbon dates
        $completionDates = $habit->completions
            ->pluck('completed_at')
            ->map(fn($d) => \Carbon\Carbon::parse($d)->startOfDay())
            ->sortDesc();

        // Check if habit is done for the selected date
        $habit->done = $completionDates->contains(fn($d) => $d->eq($selectedDate));

        // Calculate streak backwards from selected date
        $streak = 0;
        $currentDate = $selectedDate->copy();

        foreach ($completionDates as $date) {
            if ($date->eq($currentDate)) {
                $streak++;
                $currentDate->subDay();
            } elseif ($date->lt($currentDate)) {
                break; // streak broken
            }
        }

        $habit->streak = $streak;
    });

    return response()->json($habits);
}


    public function today()
    {
        $date = Carbon::today();
        $habits = auth()->user()->habits()
            ->get()
            ->filter(fn($habit) => $habit->isDueToday($date));

        return response()->json($habits->values());
    }

    public function week()
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $habits = auth()->user()->habits()
            ->get()
            ->filter(function ($habit) use ($startOfWeek, $endOfWeek) {
                return $habit->isDueInRange($startOfWeek, $endOfWeek);
            });

        return response()->json($habits->values());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => 'nullable|string|max:100',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'answer_type' => 'required|string|in:yes_no,quantity,time',
            'recurrence_type' => 'required|string|in:daily,weekly,monthly,yearly,times_per_period,interval',
            'weekdays' => 'nullable|array',
            'month_days' => 'nullable|array',
            'year_days' => 'nullable|array',
            'interval_value' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $habit = auth()->user()->habits()->create($data);
        return response()->json($habit, 201);
    }

    public function show(Habit $habit)
    {
        // $this->authorize('view', $habit); // ensure belongs to user
        return response()->json($habit);
    }

    public function update(Request $request, Habit $habit)
    {
        $this->authorize('update', $habit);

        $data = $request->validate([
            'category' => 'sometimes|string|max:100',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'answer_type' => 'sometimes|string|in:yes_no,quantity,time',
            'recurrence_type' => 'sometimes|string|in:daily,weekly,monthly,yearly,times_per_period,interval',
            'interval' => 'nullable|integer|min:1',
            'times_per_period' => 'nullable|integer|min:1',
            'weekdays' => 'nullable|array',
            'weekdays.*' => 'string|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $habit->update($data);
        return response()->json($habit);
    }

    public function destroy(Habit $habit)
{
    $user = auth()->user();

    if ($habit->user_id !== $user->id) {
        return response()->json(['message' => 'Forbidden'], 403);
    }

    $habit->delete();

    return response()->json(['message' => 'Habit deleted']);
}

    public function destroyAll(Request $request)
    {
        $user = auth()->user();
        $user->habits()->delete();
        return response()->json(['message' => 'All habits deleted']);
    }
}
