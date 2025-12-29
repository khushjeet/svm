<?php

namespace App\Http\Controllers;

use App\Events\NewLeaveRequest;
use Illuminate\Http\Request;
use App\Models\TeacherAttendance;
use App\Models\LeaveRequest;
use App\Models\Sclass;
use App\Models\Teacher;
use App\Models\TeacherClassSubject;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use NewLeaveRequest as GlobalNewLeaveRequest;

class TeacherDashboardController extends Controller
{
    /**
     * Show teacher dashboard with attendance history and leave requests
     */
public function index()
    {

        $id = Auth::id();

        return view('teacher.teacher_admin.index',compact('id'));
    }



    public function attendance_view(Request $request)
    {

        $teacher = Teacher::where('user_id', Auth::id())->first();
        if (!$teacher) {
            return redirect()->back()->with('error', 'Teacher not found.');
        }

        
        $query = TeacherAttendance::where('teacher_id', $teacher->id);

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

$leaveRequests = LeaveRequest::where('teacher_id', $teacher->id)
                             ->latest('created_at')
                             ->paginate(5)
                             ->appends($request->all());


        return view('teacher.dashboard', compact('attendances', 'leaveRequests'));
    }

    /**
     * Mark attendance with selfie and location
     */
// in App\Http\Controllers\TeacherDashboardController.php
public function markAttendance(Request $request)
{
    $request->validate([
        'selfie'    => 'required|string',
        'latitude'  => 'required',
        'longitude' => 'required',
        'punch_type'=> 'nullable|string|in:in,out',
    ]);

    $teacher = Teacher::where('user_id', Auth::id())->first();
    if (!$teacher) {
        Log::warning("Teacher not found for user: " . Auth::id());
        return response()->json(['status' => false, 'message' => 'Teacher not found.'], 404);
    }

    // Accept punch_type but even if not sent behave as 'in'
    $punchType = $request->input('punch_type', 'in');

    try {
        $imageData = $request->selfie;
        $image = preg_replace('#^data:image/\w+;base64,#i', '', $imageData);
        $image = str_replace(' ', '+', $image);
        $imageName = 'selfie_' . time() . '_' . ($punchType === 'out' ? 'out' : 'in') . '.jpg';
        $path = 'selfies/' . $imageName;

        // Save to storage/app/public/selfies/...
        Storage::disk('public')->put($path, base64_decode($image));
    } catch (\Exception $e) {
        Log::error("Selfie upload failed: " . $e->getMessage());
        return response()->json(['status' => false, 'message' => 'Invalid image data.'], 422);
    }

    // Create the attendance record — now includes punch_type
    $attendance = TeacherAttendance::create([
        'teacher_id'  => $teacher->id,
        'user_id'     => Auth::id(),
        'selfie_path' => $path,
        'latitude'    => $request->latitude,
        'longitude'   => $request->longitude,
        'status'      => 'present',     // keep 'present' for both in and out as requested
        'punch_type'  => $punchType,    // <-- added this line to persist punch type
        'marked_at'   => now(),
    ]);

    return response()->json([
        'status'        => true,
        'message'       => ($punchType === 'out') ? 'Punch out recorded successfully.' : 'Attendance marked successfully.',
        'punch_type'    => $punchType,
        'attendance_id' => $attendance->id,
        'marked_at'     => $attendance->marked_at->toDateTimeString(),
    ]);
}

    /**
     * Mark On Duty (OD)
     */
    public function markOD(Request $request)
    {
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        $teacher = Teacher::where('user_id', Auth::id())->first();
        if (!$teacher) {
            return response()->json(['status' => false, 'message' => 'Teacher not found.'], 404);
        }

        TeacherAttendance::create([
            'teacher_id' => $teacher->id,
            'user_id' => Auth::id(),
            'status' => 'od',
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'marked_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'OD marked successfully.'
        ]);
    }

    /**
     * Submit a leave request
     */
public function requestLeave(Request $request)
{
    $request->validate([
        'leave_date' => 'required|date',
        'reason' => 'required|string|max:500',
    ]);

    $teacher = Teacher::where('user_id', Auth::id())->first();
    if (!$teacher) {
        return response()->json(['status' => false, 'message' => 'Teacher not found.'], 404);
    }

    LeaveRequest::create([
        'teacher_id' => $teacher->id,
        'leave_date' => $request->leave_date,
        'reason' => $request->reason,
        'status' => 'pending',
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Leave request submitted successfully.'
    ]);
}


/**
 * Download attendance as CSV
     */
    public function downloadCSV(Request $request)
    {
        $teacher = Teacher::where('user_id', Auth::id())->first();
        if (!$teacher) {
            return response()->json(['status' => false, 'message' => 'Teacher not found.'], 404);
        }

        $query = TeacherAttendance::where('teacher_id', $teacher->id);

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

        $csvHeader = "Date,Status,Latitude,Longitude\n";
        $csvData = $attendances->map(function ($row) {
            return $row->marked_at . ',' . $row->status . ',' . $row->latitude . ',' . $row->longitude;
        })->implode("\n");

        $csv = $csvHeader . $csvData;

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="attendance.csv"',
        ]);
    }

    /**
     * Download attendance as PDF
     */
    public function downloadPDF(Request $request)
    {
        $teacher = Teacher::where('user_id', Auth::id())->first();
        if (!$teacher) {
            return redirect()->back()->with('error', 'Teacher not found.');
        }

        $query = TeacherAttendance::where('teacher_id', $teacher->id);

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

        $pdf = Pdf::loadView('teacher.attendance_pdf', [
            'attendances' => $attendances,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
        ]);

        return $pdf->download('attendance-history.pdf');
    }


}
