@extends('layouts.app')

@section('content_one')
    <div class="container" style="height: 1200px">
        <div class="container" style="width: fit-content">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <h1>📋 Teacher Leave Requests</h1>

            <table class="table table-bordered" id="leave-requests">
                <thead>
                    <tr>
                        <th>Teacher Name</th>
                        <th>Leave Date</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($leaveRequests as $leave)
                        <tr>
                            <td>{{ $leave->teacher->first_name ?? 'Unknown' }} {{ $leave->teacher->last_name ?? '' }}</td>
                            <td>{{ $leave->leave_date }}</td>
                            <td>{{ $leave->reason }}</td>
                            <td>
                                @if ($leave->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($leave->status == 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-secondary">Rejected</span>
                                @endif
                            </td>
                            <td>
                                @if ($leave->status == 'pending')
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            Action
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <form method="POST"
                                                    action="{{ route('admin.teacher.admin.leave.status.update', [$leave->id]) }}">
                                                    @csrf
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit"
                                                        class="dropdown-item text-success">Approve</button>
                                                </form>
                                            </li>
                                            <li>
                                                <form method="POST"
                                                    action="{{ route('admin.teacher.admin.leave.status.update', [$leave->id]) }}">
                                                    @csrf
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="dropdown-item text-danger">Reject</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                @else
                                    <span class="text-muted">No Action</span>
                                @endif
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination Links -->
            <div class="d-flex justify-content-center">
                {{ $leaveRequests->links() }}
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/app.js') }}"></script>

    <script>
        Echo.channel('admin.leave-requests')
            .listen('.leave.requested', (e) => {
                const table = document.querySelector('#leave-requests tbody');

                const row = `
                <tr>
                    <td>${e.leave.teacher.first_name} ${e.leave.teacher.last_name}</td>
                    <td>${e.leave.date}</td>
                    <td>${e.leave.reason}</td>
                    <td><span class="badge bg-warning">Pending</span></td>
                    <td>
                        <form method="POST" action="/admin/leave-approve/${e.leave.id}">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                        </form>
                    </td>
                </tr>
            `;

                // Insert the new row at the top of the table
                table.insertAdjacentHTML('afterbegin', row);
            });
    </script>
@endsection
<!-- Place at bottom or in layout -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
