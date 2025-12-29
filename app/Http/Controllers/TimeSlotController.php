<?php
namespace App\Http\Controllers;

use App\Models\TimeSlot;
use Illuminate\Http\Request;

class TimeSlotController extends Controller
{
    public function index()
    {
        $timeSlots = TimeSlot::all();
        return view('admin.time_slots.index', compact('timeSlots'));
    }

    public function create()
    {
        return view('admin.time_slots.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'slot_label' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time'   => 'required',
        ]);

        TimeSlot::create($request->all());
        return redirect()->route('time_slots.index')->with('success', 'Time slot created successfully.');
    }

    public function edit(TimeSlot $timeSlot)
    {
        return view('admin.time_slots.edit', compact('timeSlot'));
    }

    public function update(Request $request, TimeSlot $timeSlot)
    {
        $request->validate([
            'slot_label' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time'   => 'required',
        ]);

        $timeSlot->update($request->all());
        return redirect()->route('time_slots.index')->with('success', 'Time slot updated successfully.');
    }

    public function destroy(TimeSlot $timeSlot)
    {
        $timeSlot->delete();
        return redirect()->route('time_slots.index')->with('success', 'Time slot deleted successfully.');
    }
}
