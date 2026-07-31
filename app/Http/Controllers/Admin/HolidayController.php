<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PublicHoliday;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->year ?? now()->year;

        $holidays = PublicHoliday::orderBy('holiday_date')->get();

        return view('admin.holidays.index', compact('holidays', 'year'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'holiday_date' => 'required|date',
            'name'         => 'required|string|max:150',
            'is_recurring' => 'nullable|boolean',
        ]);

        PublicHoliday::create([
            ...$validated,
            'is_recurring' => $request->boolean('is_recurring'),
        ]);

        return back()->with('status', 'Feriadu foun aumenta ona.');
    }

    public function destroy(PublicHoliday $holiday)
    {
        $holiday->delete();

        return back()->with('status', 'Feriadu hasai ona.');
    }
}
