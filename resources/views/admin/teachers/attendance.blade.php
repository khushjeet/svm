@extends('layouts.app')

@section('content_one')
<div class="container" style="height: 1200px">
    <div class="container" style="width: fit-content ">
    <h3 class="mb-4">👨‍🏫 All Teachers – Today’s Attendance</h3>
    <div class="row">
        @foreach($teachers as $teacher)
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">{{ $teacher->first_name }} {{$teacher->last_name}}</h5>

                    @if($teacher->todayAttendance)
                        <p>Status:
                            <span class="badge bg-{{ $teacher->todayAttendance->status == 'od' ? 'warning' : 'success' }}">
                                {{ strtoupper($teacher->todayAttendance->status) }}
                            </span>
                        </p>
                        <p>Date and time: {{ \Carbon\Carbon::parse($teacher->todayAttendance->marked_at)->format('d M Y h:i A') }}</p>
                        <p>Lat: {{ $teacher->todayAttendance->latitude }}</p>
                        <p>Lng: {{ $teacher->todayAttendance->longitude }}</p>
                    @else
                        <p class="text-muted">No attendance today</p>
                    @endif

                    <a href="{{route('admin.teacher.attendance.individual', $teacher->id)}}" class="btn btn-outline-primary w-100">View Full History</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
</div>
@endsection
