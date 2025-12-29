@extends('layouts.app')

@section('content_one')
<div class="container" style="height: 1200px; overflow-y: auto; width: fit-content;">
    <h2 class="mb-4">Timetable Assignments</h2>

    <a href="{{ route('timetable_assignments.create') }}" class="btn btn-success mb-3">Add Assignment</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Day</th>
                <th>Time Slot</th>
                <th>Teacher</th>
                <th>Class</th>
                <th>Subject</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($assignments as $assignment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $assignment->day }}</td>
                    <td>{{ $assignment->timeSlot->start_time }} - {{ $assignment->timeSlot->end_time }}</td>
                    <td>{{ $assignment->teacher->first_name }} {{$assignment->teacher->last_name}}</td>
                    <td>{{ $assignment->class->class_name_in_words }}</td>
                    <td>{{ $assignment->subject->subject }}</td>61
                    <td>
                        <a href="{{ route('timetable_assignments.edit', $assignment->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('timetable_assignments.destroy', $assignment->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
