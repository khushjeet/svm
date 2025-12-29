<?php
namespace App\Http\Controllers;

use App\Models\TimetableAssignment;
use App\Models\Teacher;
use App\Models\Sclass;
use App\Models\Subject;
use App\Models\TimeSlot;
use Illuminate\Http\Request;

class TimetableAssignmentController extends Controller
{
    public function index()
    {
        $assignments = TimetableAssignment::with(['teacher', 'class', 'subject', 'timeSlot'])->get();
        return view('admin.timetable_assignments.index', compact('assignments'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        $classes = Sclass::all();
        $subjects = Subject::all();
        $timeSlots = TimeSlot::all();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        return view('admin.timetable_assignments.create', compact('teachers', 'classes', 'subjects', 'timeSlots', 'days'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required',
            'class_id' => 'required',
            'subject_id' => 'required',
            'time_slot_id' => 'required',
            'day' => 'required'
        ]);

        TimetableAssignment::create($request->all());

        return redirect()->route('timetable_assignments.index')->with('success', 'Assignment created successfully!');
    }

    public function edit($id)
    {
        $assignment = TimetableAssignment::findOrFail($id);
        $teachers = Teacher::all();
        $classes = Sclass::all();
        $subjects = Subject::all();
        $timeSlots = TimeSlot::all();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        return view('admin.timetable_assignments.edit', compact('assignment', 'teachers', 'classes', 'subjects', 'timeSlots', 'days'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'teacher_id' => 'required',
            'class_id' => 'required',
            'subject_id' => 'required',
            'time_slot_id' => 'required',
            'day' => 'required'
        ]);

        $assignment = TimetableAssignment::findOrFail($id);
        $assignment->update($request->all());

        return redirect()->route('timetable_assignments.index')->with('success', 'Assignment updated successfully!');
    }

    public function destroy($id)
    {
        $assignment = TimetableAssignment::findOrFail($id);
        $assignment->delete();

        return redirect()->route('timetable_assignments.index')->with('success', 'Assignment deleted successfully!');
    }
}
