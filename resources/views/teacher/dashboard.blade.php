<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 + jQuery -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body { background-color: #f0f2f5; }
        video, canvas { width: 100%; border-radius: 0.5rem; }
        .history-img { height: 50px; width: 50px; object-fit: cover; border-radius: 5px; }
    </style>
</head>
<body>
@php
    use App\Models\Teacher;
    use App\Models\TeacherAttendance;
    use Illuminate\Support\Facades\Auth;
    // Determine teacher & today's latest attendance to set initial state for punch in/out
    $teacher = Teacher::where('user_id', Auth::id())->first();
    $hasPunchedIn = false;
    if ($teacher) {
        $lastToday = TeacherAttendance::where('teacher_id', $teacher->id)
            ->whereDate('marked_at', now()->toDateString())
            ->latest('marked_at')
            ->first();
        // If last record exists and last->punch_type === 'in' then show 'Punch Out' next
        if ($lastToday && ($lastToday->punch_type === 'in' || (empty($lastToday->punch_type) && $lastToday->status === 'present'))) {
            // If punch_type is not available (legacy records), treat present as 'in'
            $hasPunchedIn = ($lastToday->punch_type === 'in' || $lastToday->status === 'present');
        }
    }
@endphp

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-primary">👨‍🏫 Teacher Dashboard</h3>
        <div>
            <a href="{{ route('logout') }}" class="btn btn-outline-danger me-2"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                🔒 Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>

    <div class="row g-4">
        <!-- LEFT SIDE -->
        <div class="col-md-6">
            <!-- 📸 Mark Attendance -->
            <h4 class="mb-3"><a href="{{ route('portal.teacher.index') }}"> HomePage</a></h4>
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="card-title">📸 Mark Attendance</h5>
                    <div id="startAttendanceBlock">
                        <button id="startCameraBtn" class="btn btn-outline-primary w-100">
                            {{-- initial label set by JS using server value --}}
                            Start Camera &amp; Mark Attendance
                        </button>
                    </div>
                    <div id="cameraFormBlock" class="d-none mt-3">
                        <video id="camera" autoplay></video>
                        <canvas id="snapshot" class="d-none"></canvas>
                        <form id="attendanceForm" class="mt-2">
                            @csrf
                            <input type="hidden" name="latitude" id="att-lat">
                            <input type="hidden" name="longitude" id="att-lng">
                            <input type="hidden" name="selfie" id="capturedImage">
                            {{-- punch_type hidden input (will be set by JS) --}}
                            <input type="hidden" name="punch_type" id="punch-type" value="">
                            <button type="submit" class="btn btn-success w-100 mt-2">Capture &amp; Submit Attendance</button>
                            <button type="button" id="cancelCameraBtn" class="btn btn-secondary w-100 mt-2 d-none">Cancel</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- 📋 Mark OD -->
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="card-title">📋 Mark On Duty (OD)</h5>
                    <form id="odForm">
                        @csrf
                        <input type="hidden" name="latitude" id="od-lat">
                        <input type="hidden" name="longitude" id="od-lng">
                        <button type="submit" class="btn btn-warning w-100">Mark as OD</button>
                    </form>
                </div>
            </div>

            <!-- 📝 Request Leave -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">📝 Request Leave</h5>
                    <form id="leaveForm">
                        @csrf
                        <div class="mb-2">
                            <label>Date</label>
                            <input type="date" name="leave_date" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Reason</label>
                            <textarea name="reason" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">Submit Leave Request</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="col-md-6">
            <!-- 📅 Attendance History -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title">📅 Attendance History</h5>
                <div>
                    <a href="{{ route('portal.teacher.download_csv', request()->only(['from_date', 'to_date', 'status'])) }}" class="btn btn-sm btn-outline-secondary">📄 CSV</a>
                    <a href="{{ route('portal.teacher.download_pdf', request()->only(['from_date', 'to_date', 'status'])) }}" class="btn btn-sm btn-outline-secondary">📄 PDF</a>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <!-- Filter -->
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-4">
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-4">
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                        <div class="col-md-4">
                            <select name="status" class="form-control">
                                <option value="">-- All Status --</option>
                                <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                                <option value="od" {{ request('status') == 'od' ? 'selected' : '' }}>On Duty</option>
                                <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                            </select>
                        </div>
                        <div class="col-md-12 text-end">
                            <button class="btn btn-primary mt-2">Apply Filters</button>
                        </div>
                    </form>

                    <!-- Attendance Table -->
<!-- Attendance Table -->
<table class="table table-bordered table-striped">
    <thead class="table-light">
        <tr>
            <th>Photo</th>
            <th>Date</th>
            <th>Status</th>
            <th>Punch Type</th>
            <th>Time</th>
        </tr>
    </thead>
    <tbody>
    @forelse($attendances as $att)
        <tr>
            <td>
                @if($att->selfie_path)
                    <img src="{{ asset('storage/' . $att->selfie_path) }}" class="history-img" alt="Selfie">
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>

            <td>{{ \Carbon\Carbon::parse($att->marked_at)->format('d M Y') }}</td>

            <td>
                <span class="badge bg-{{ $att->status === 'od' ? 'warning' : ($att->status === 'absent' ? 'danger' : 'success') }}">
                    {{ strtoupper($att->status) }}
                </span>
            </td>

            <td>
                @if($att->punch_type === 'in')
                    <span class="badge bg-primary">Punch In</span>
                @elseif($att->punch_type === 'out')
                    <span class="badge bg-info text-dark">Punch Out</span>
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>

            <td>{{ \Carbon\Carbon::parse($att->marked_at)->format('h:i A') }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center text-muted">No attendance records</td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="mt-3 d-flex justify-content-center">
    {{ $attendances->links() }}
</div>

                    <div class="mt-3 d-flex justify-content-center">
                        {{ $attendances->links() }}
                    </div>
                </div>
            </div>

            <!-- 📝 Leave Request History -->
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h5 class="card-title">📝 Leave Request History</h5>
                    <p class="text-muted small">
                        Showing {{ $leaveRequests->firstItem() }} to {{ $leaveRequests->lastItem() }} of {{ $leaveRequests->total() }} requests
                    </p>

                    <table class="table table-bordered table-striped">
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
                            <tr><td colspan="3" class="text-center">No leave requests</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                    <div class="mt-3 d-flex justify-content-center">
                        {{ $leaveRequests->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const video = document.getElementById('camera');
    const canvas = document.getElementById('snapshot');
    const selfieInput = document.getElementById('capturedImage');
    const startCameraBtn = $('#startCameraBtn');
    const cameraFormBlock = $('#cameraFormBlock');
    const startAttendanceBlock = $('#startAttendanceBlock');
    const attendanceForm = $('#attendanceForm');
    const cancelCameraBtn = $('#cancelCameraBtn');
    const punchTypeInput = $('#punch-type');

    // Server-side initial state (true if user has punched in and next action should be punch out)
    let hasPunchedIn = {!! json_encode($hasPunchedIn) !!} || false;
    let currentStream = null;

    function updateButtonLabel() {
        if (hasPunchedIn) {
            startCameraBtn.text('Start Camera & Mark Punch Out');
            attendanceForm.find('button[type="submit"]').text('Capture & Submit Punch Out');
            punchTypeInput.val('out');
        } else {
            startCameraBtn.text('Start Camera & Mark Attendance');
            attendanceForm.find('button[type="submit"]').text('Capture & Submit Attendance');
            punchTypeInput.val('in');
        }
    }

    updateButtonLabel();

    function startCamera() {
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => {
                currentStream = stream;
                video.srcObject = stream;
                cameraFormBlock.removeClass('d-none');
                startAttendanceBlock.hide();
                cancelCameraBtn.removeClass('d-none');
            })
            .catch(() => alert("Camera access denied!"));
    }

    function stopCamera() {
        if (currentStream) {
            currentStream.getTracks().forEach(t => t.stop());
            currentStream = null;
        }
        if (video) video.srcObject = null;
        cameraFormBlock.addClass('d-none');
        startAttendanceBlock.show();
        cancelCameraBtn.addClass('d-none');
    }

    startCameraBtn.on('click', function () {
        startCamera();
    });

    cancelCameraBtn.on('click', function () {
        stopCamera();
    });

    function getLocation(callback, latSelector, lngSelector) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(pos => {
                $(latSelector).val(pos.coords.latitude);
                $(lngSelector).val(pos.coords.longitude);
                callback();
            }, () => alert("Allow location access."));
        } else {
            alert("Geolocation not supported.");
        }
    }

    attendanceForm.submit(function (e) {
        e.preventDefault();

        // capture snapshot from video
        canvas.width = video.videoWidth || 640;
        canvas.height = video.videoHeight || 480;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        const imageData = canvas.toDataURL('image/jpeg');
        selfieInput.value = imageData;

        // ensure punch_type set
        punchTypeInput.val(hasPunchedIn ? 'out' : 'in');

        getLocation(() => {
            let formData = new FormData(this);
            $.ajax({
                url: "{{ route('portal.teacher.attendance') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: res => {
                    // show message
                    alert(res.message || 'Success');

                    // toggle client state based on server reply's punch_type
                    if (res.punch_type) {
                        // if server says 'in' -> now show punch out option
                        hasPunchedIn = (res.punch_type === 'in') ? true : false;
                    } else {
                        // fallback: toggle
                        hasPunchedIn = !hasPunchedIn;
                    }

                    updateButtonLabel();
                    stopCamera();

                    // Optionally reload to show latest row: uncomment if you prefer reload
                    // location.reload();
                },
                error: () => alert("Attendance failed to submit.")
            });
        }, '#att-lat', '#att-lng');
    });

    // OD form remains same
    $('#odForm').submit(function (e) {
        e.preventDefault();
        getLocation(() => {
            $.ajax({
                url: "{{ route('portal.teacher.mark_od') }}",
                type: "POST",
                data: $('#odForm').serialize(),
                success: res => {
                    alert(res.message);
                    location.reload();
                },
                error: () => alert("Failed to mark On Duty.")
            });
        }, '#od-lat', '#od-lng');
    });

    // Leave form remains same
    $('#leaveForm').submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: "{{ route('portal.teacher.request_leave') }}",
            type: "POST",
            data: $('#leaveForm').serialize(),
            success: res => {
                alert(res.message);
                $('#leaveForm')[0].reset();
            },
            error: () => alert("Failed to submit leave request.")
        });
    });

    window.addEventListener('beforeunload', () => {
        if (currentStream) {
            currentStream.getTracks().forEach(t => t.stop());
        }
    });
</script>
</body>
</html>
