<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Teacher;
use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use App\Models\Sclass;
use App\Models\TeacherAttendance;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Teacher::query();

            if ($search = trim($request->get('search'))) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%$search%")
                        ->orWhere('last_name', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%");
                });
            }

            $teachers = $query->paginate(10);

            return response()->json([
                'html' => view('admin.teachers.partials.table', compact('teachers'))->render(),
                'pagination' => $teachers->render(),
                'status' => true,
            ]);
        }

        $teachers = Teacher::all();
        return view('admin.teachers.all_teachers', compact('teachers'));
    }

    public function create()

    {
        $class = Sclass::all();
        return view('admin.teachers.add_teacher', compact('class'));
    }

    public function store(StoreTeacherRequest $request)
    {
        DB::beginTransaction();

        try {
            $teacher = new Teacher();
            $teacher->first_name = $request->first_name;
            $teacher->last_name = $request->last_name;
            $teacher->email = $request->email;
            $teacher->joining_date = $request->joining_date;
            $teacher->password = Hash::make($request->password);
            $teacher->mobile_number = $request->mobile_number;
            $teacher->gender = $request->gender;
            $teacher->designation = $request->designation;
            $teacher->class = $request->class;
            $teacher->dob = $request->dob;
            $teacher->qualifications = $request->qualifications;

            if ($request->hasFile('profile_image')) {
                $teacher->profile_image = $request->file('profile_image')->store('teacher_profile_image', 'public');
            }

            if ($request->hasFile('doc')) {
                $teacher->doc = $request->file('doc')->store('documents', 'public');
            }

            $teacher->save();

            $user = User::create([
                'name' => $teacher->first_name . ' ' . $teacher->last_name,
                'email' => $teacher->email,
                'password' => Hash::make($request->password),
                'role' => 'teachers',
                'teacher_id' => $teacher->id,
                'student_id' => null,
                'visible_password' => $request->password,
            ]);

            $teacher->user_id = $user->id;
            $teacher->save();

            DB::commit();

            return redirect()->route('dashboard')->with('success', 'Teacher and user account created successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Teacher store error:', ['error' => $e->getMessage()]);
            return redirect()->back()->withErrors(['error' => 'Failed to save teacher. ' . $e->getMessage()]);
        }
    }

    public function show(string $id)
    {
        $teacher = Teacher::findOrFail($id);
        $user = User::where('teacher_id', $teacher->id)->first();
        return view('admin.teachers.teacher-profile', compact('teacher', 'user'));
    }

    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);

        return view('admin.teachers.edit_teacher', compact('teacher'));
    }

    public function update(UpdateTeacherRequest $request, string $id)
    {
        $teacher = Teacher::findOrFail($id);

        $teacher->first_name = $request->first_name;
        $teacher->last_name = $request->last_name;
        $teacher->email = $request->email;
        $teacher->joining_date = $request->joining_date;
        $teacher->mobile_number = $request->mobile_number;
        $teacher->gender = $request->gender;
        $teacher->designation = $request->designation;
        $teacher->class = $request->class;
        $teacher->dob = $request->dob;
        $teacher->qualifications = $request->qualifications;

        if ($request->hasFile('profile_image')) {
            if ($teacher->profile_image && File::exists(public_path('storage/' . $teacher->profile_image))) {
                File::delete(public_path('storage/' . $teacher->profile_image));
            }

            $teacher->profile_image = $request->file('profile_image')->store('teacher_profile_image', 'public');
        }

        if ($request->filled('password')) {
            $teacher->password = Hash::make($request->password);
        }

        $teacher->save();

        return redirect()->route('dashboard')->with('success', 'Teacher updated successfully!');
    }

    public function destroy(string $id)
    {
        $teacher = Teacher::findOrFail($id);

        if ($teacher->profile_image && File::exists(public_path('storage/' . $teacher->profile_image))) {
            File::delete(public_path('storage/' . $teacher->profile_image));
        }

        $teacher->delete();

        return redirect()->route('dashboard')->with('success', 'Teacher deleted successfully!');
    }

    public function attendance()
    {
        $attendances = TeacherAttendance::all();
        $teachers = Teacher::all();
        return view('admin.teachers.attendance', compact('attendances', 'teachers'));
    }

    public function individualAttendance(Request $request, $id)
    {
        $teacher = User::findOrFail($id);

        $attendances = TeacherAttendance::where('teacher_id', $id)
            ->when($request->from_date, fn($q) => $q->whereDate('marked_at', '>=', $request->from_date))
            ->when($request->to_date, fn($q) => $q->whereDate('marked_at', '<=', $request->to_date))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        return view('admin.teachers.individual_attendance', compact('teacher', 'attendances'));
    }

    public function leaveRequests()
    {
        $leaveRequests = LeaveRequest::with('teacher')->latest()->get();
        return view('admin.teachers.leave_requests', compact('leaveRequests'));
    }
}
