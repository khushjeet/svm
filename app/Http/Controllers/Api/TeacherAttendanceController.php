<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TeacherAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeacherAttendanceController extends Controller
{
    // no middleware here — you can add route middleware later
public function index(Request $request)
{
    if (Auth::check() === false) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthenticated.'
        ], 401);
    }

    $query = TeacherAttendance::with(['teacher', 'user'])
        ->where('user_id', Auth::id()); // only current user

    // Optional teacher filter
    if ($request->teacher_id) {
        $query->where('teacher_id', $request->teacher_id);
    }

    // Optional date filter
    if ($request->date) {
        $query->whereDate('marked_at', $request->date);
    }

    return response()->json([
        'status' => true,
        'data' => $query->orderBy('id', 'desc')->get()
    ]);
}


    public function store(Request $request)
    {
        // require authentication manually
        if (Auth::check() === false) {
            return response()->json(['status'=>false,'message'=>'Unauthenticated.'], 401);
        }

        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'status'     => 'required|string',
            'latitude'   => 'nullable|numeric',
            'longitude'  => 'nullable|numeric',
            'marked_at'  => 'nullable|date',
            'punch_type' => 'nullable|string',
            'selfie'     => 'nullable|image|max:4096',
        ]);

        $data = $request->only([
            'teacher_id','status','latitude','longitude','marked_at','punch_type'
        ]);

        // always use token user
        $data['user_id'] = Auth::id();

        if ($request->hasFile('selfie')) {
            $path = $request->file('selfie')->store('teacher_selfies','public');
            $data['selfie_path'] = $path;
        }

        $attendance = TeacherAttendance::create($data);

        return response()->json(['status'=>true,'message'=>'Attendance marked','data'=>$attendance], 201);
    }

    // show / destroy unchanged...
}
