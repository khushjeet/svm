@extends('layouts.app')

@section('content_one')
<div class="container" style="height: 1200px; overflow-y: auto; width: fit-content;">
    <h2 class="mb-4">Edit Timetable Assignment</h2>

    <form method="POST" action="{{ route('timetable_assignments.update', $assignment->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Day</label>
            <select name="day" class="form-control">
                @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                    <option value="{{ $day }}" {{ $assignment->day === $day ? 'selected' : '' }}>{{ $day }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Time Slot</label>
            <select name="time_slot_id" class="form-control">
                @foreach ($timeSlots as $slot)
                    <option value="{{ $slot->id }}" {{ $assignment->time_slot_id == $slot->id ? 'selected' : '' }}>
                        {{ $slot->start_time }} - {{ $slot->end_time }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Teacher</label>
            <select name="teacher_id" class="form-control">
                @foreach ($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ $assignment->teacher_id == $teacher->id ? 'selected' : '' }}>
                        {{ $teacher->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Class</label>
            <select name="class_id" class="form-control">
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" {{ $assignment->class_id == $class->id ? 'selected' : '' }}>
                        {{ $class->class_name_in_words }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Subject</label>
            <select name="subject_id" class="form-control">
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ $assignment->subject_id == $subject->id ? 'selected' : '' }}>
                        {{ $subject->subject }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
