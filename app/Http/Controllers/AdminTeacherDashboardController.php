<?php

namespace App\Http\Controllers;

use App\Events\TeacherLeaveRequested;
use Illuminate\Http\Request;
use App\Models\TeacherAttendance;
use App\Models\LeaveRequest;
use App\Models\Teacher;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Str;

class AdminTeacherDashboardController extends Controller
{
    // Show the dashboard


    // Show attendance page

 public function attendance()
    {
        $attendances = TeacherAttendance::all();
        $teachers = Teacher::all();
        $leaveRequests = LeaveRequest::with('teacher')->latest('leave_date')->get();
        return view('admin.teachers.attendance', compact('attendances','teachers','leaveRequests'));
    }

public function leaveRequests(Request $request)
{

    $leaveRequests = LeaveRequest::latest('created_at')
        ->with('teacher') // Eager load teacher relationship
        ->paginate(10); // 10 per page


    return view('admin.teachers.leave_requests', compact('leaveRequests', ));
}

public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:approved,rejected',
    ]);

    $leave = LeaveRequest::findOrFail($id);
    $leave->status = $request->status;
    $leave->save();

    return redirect()->back()->with('success', "Leave request has been {$request->status}.");
}

public function individualAttendance(Request $request, $id)
{
    $query = TeacherAttendance::where('teacher_id', $id);

    if ($request->from_date && $request->to_date) {
        $query->whereBetween('marked_at', [
            $request->from_date . ' 00:00:00',
            $request->to_date . ' 23:59:59'
        ]);
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    $attendances = $query->latest('marked_at')
                         ->paginate(10)
                         ->appends($request->all());

    $leaveRequests = LeaveRequest::where('teacher_id', $id)
                                 ->latest('leave_date')
                                 ->paginate(10);

    $teacher = Teacher::find($id); // CORRECTED

    return view('admin.teachers.individual_attendance', compact('attendances', 'leaveRequests', 'teacher'));
}



    // Mark attendance with selfie and location

public function markAttendance(Request $request)
{
    $request->validate([
        'selfie' => 'required',
        'latitude' => 'required',
        'longitude' => 'required',
    ]);

    // Decode base64 image
    $imageData = $request->selfie;
    $image = str_replace('data:image/jpeg;base64,', '', $imageData);
    $image = str_replace(' ', '+', $image);
    $imageName = 'selfie_' . time() . '.jpg';
    $path = 'selfies/' . $imageName;

    Storage::disk('public')->put($path, base64_decode($image));

 TeacherAttendance::create([
    'teacher_id' => Auth::id(),
    'selfie_path' => $path,
    'latitude' => $request->latitude,
    'longitude' => $request->longitude,
    'status' => 'present',
    'marked_at' => now(),
]);


    return response()->json(['status' => true, 'message' => 'Attendance marked successfully.']);
}
    // Mark On Duty (OD)
    public function markOD(Request $request)
    {
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        TeacherAttendance::create([
            'teacher_id' => Auth::id(),
            'status' => 'od',
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'OD marked successfully.'
        ]);
    }



public function downloadCSV(Request $request, $id)
{
    $query = TeacherAttendance::where('teacher_id', $id);

    if ($request->from_date && $request->to_date) {
        $query->whereBetween('marked_at', [
            $request->from_date . ' 00:00:00',
            $request->to_date . ' 23:59:59'
        ]);
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    $attendances = $query->latest()->get();

    // Optional: get teacher name for filename
    $teacher = Teacher::find($id);
    $teacherName = $teacher ? \Illuminate\Support\Str::slug($teacher->first_name . '-' . $teacher->last_name) : 'teacher';

    // CSV content
    $csvHeader = "Date,Status,Latitude,Longitude\n";
    $csvData = $attendances->map(function ($row) {
        return '"' . \Carbon\Carbon::parse($row->marked_at)->format('d M Y H:i') . '","' .
               strtoupper($row->status) . '","' .
               $row->latitude . '","' .
               $row->longitude . '"';
    })->implode("\n");

    $csv = "\xEF\xBB\xBF" . $csvHeader . $csvData; // UTF-8 BOM for Excel support

    return Response::make($csv, 200, [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename="' . $teacherName . '-attendance.csv"',
    ]);
}


public function downloadPDF(Request $request, $id)
{
    $query = TeacherAttendance::where('teacher_id', $id);

    if ($request->from_date && $request->to_date) {
        $query->whereBetween('marked_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    $attendances = $query->latest()->get();

    $teacher = Teacher::find($id); // ✅ Fetch the teacher

    $pdf = Pdf::loadView('admin.teachers.attendance_pdf', [
        'attendances' => $attendances,
        'from_date' => $request->from_date,
        'to_date' => $request->to_date,
        'teacher' => $teacher, // ✅ Pass to view
    ]);

    return $pdf->download('attendance-history.pdf');
}


}
