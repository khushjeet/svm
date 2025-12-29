@extends('layouts.app')

@section('content_one')

<div  class="container " style="width: fit-content; height: 1200px">
    <div class="container py-4">
    <h3 class="mb-4">📅 Attendance Details – {{ $teacher->first_name ?? 'N/A' }} {{$teacher ->last_name?? 'N/A'}}</h3>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="card-title">📅 Attendance History</h5>
    <div>
        <a href="{{ route('admin.teacher.portal.teacher.download_csv', ['id' => $teacher->id] + request()->only(['from_date', 'to_date', 'status'])) }}" class="btn btn-sm btn-outline-secondary">📄 CSV</a>

        <a href="{{ route('admin.teacher.portal.teacher.download_pdf', ['id' => $teacher->id] + request()->only(['from_date', 'to_date', 'status'])) }}" class="btn btn-sm btn-outline-secondary">📄 PDF</a>
    </div>
</div>

    <!-- Filters -->
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-3">
            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
        </div>
        <div class="col-md-3">
            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-control">
                <option value="">-- All Status --</option>
                <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                <option value="od" {{ request('status') == 'od' ? 'selected' : '' }}>On Duty</option>
                <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">Apply Filters</button>
        </div>
    </form>

    <!-- Attendance Table -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title">📋 Attendance Records</h5>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td>
                                @if($att->selfie_path)
                                    <img src="{{ asset('uploads/' . $att->selfie_path) }}" width="60" height="60" style="border-radius: 50%">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($att->marked_at)->format('d M Y, h:i A') }}</td>
                            <td>
                                <span class="badge bg-{{ $att->status == 'od' ? 'warning' : ($att->status == 'absent' ? 'danger' : 'success') }}">
                                    {{ strtoupper($att->punch_type) }}
                                </span>
                            </td>
                            <td>{{ $att->latitude ?? '-' }}</td>
                            <td>{{ $att->longitude ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">No attendance records found.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center mt-3">
                {{ $attendances->links() }}
            </div>
        </div>
    </div>

    <!-- Leave Request History -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">📝 Leave Request History</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Reason</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaveRequests as $leave)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($leave->leave_date)->format('d M Y') }}</td>
                            <td>{{ $leave->reason }}</td>
                            <td>
                                <span class="badge bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'secondary') }}">
                                    {{ ucfirst($leave->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">No leave requests found.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center mt-3">
                {{ $leaveRequests->links() }}
            </div>
        </div>
    </div>
</div>
</div>

@endsection
