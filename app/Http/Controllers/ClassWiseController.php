<?php
// app/Http/Controllers/ClassInfoController.php
namespace App\Http\Controllers;

use App\Models\TeacherClassSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TeacherClassSubjectMapping;
use App\Models\Sclass;
use App\Models\Student;
use App\Models\Teacher;

class ClassWiseController extends Controller
{
    public function index()
    {
        $id = Auth::id();
        $teacherId = Teacher::findOrFail($id,'user_id');
        dd($teacherId);

        return view('teacher.teacher_admin.class_info.index', compact('id'));
    }

    public function fetch(Request $request)
    {
        $classId = $request->class_id;

        $mappings = TeacherClassSubject::with(['teacher', 'subject'])
            ->where('class_id', $classId)
            ->get();

        $students = Student::where('class_id', $classId)->get();

        return response()->json([
            'mappings' => $mappings,
            'students' => $students
        ]);
    }
}
