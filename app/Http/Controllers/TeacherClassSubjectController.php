<?php

namespace App\Http\Controllers;

use App\Models\TeacherClassSubject;
use App\Models\Teacher;
use App\Models\Sclass;
use App\Models\Subject;
use Illuminate\Http\Request;

class TeacherClassSubjectController extends Controller
{
    public function index()
    {
        $mappings = TeacherClassSubject::with(['teacher', 'class', 'subject'])->get();
        return view('admin.teacher_class_subjects.index', compact('mappings'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        $classes = Sclass::all();
        $subjects = Subject::all();
        return view('admin.teacher_class_subjects.create', compact('teachers', 'classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required',
            'class_id' => 'required',
            'subject_id' => 'required',
        ]);

        TeacherClassSubject::create($request->all());

        return redirect()->route('teacher-class-subjects.index')->with('success', 'Mapping created successfully.');
    }

    public function edit(TeacherClassSubject $teacherClassSubject)
    {
        $teachers = Teacher::all();
        $classes = Sclass::all();
        $subjects = Subject::all();
        return view('admin.teacher_class_subjects.edit', compact('teacherClassSubject', 'teachers', 'classes', 'subjects'));
    }

    public function update(Request $request, TeacherClassSubject $teacherClassSubject)
    {
        $request->validate([
            'teacher_id' => 'required',
            'class_id' => 'required',
            'subject_id' => 'required',
        ]);

        $teacherClassSubject->update($request->all());

        return redirect()->route('teacher-class-subjects.index')->with('success', 'Mapping updated successfully.');
    }

    public function destroy(TeacherClassSubject $teacherClassSubject)
    {
        $teacherClassSubject->delete();
        return redirect()->route('teacher-class-subjects.index')->with('success', 'Mapping deleted successfully.');
    }
}
