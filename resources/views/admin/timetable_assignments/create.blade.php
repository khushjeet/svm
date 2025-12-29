@extends('layouts.app')

@section('content_one')
<div class="container" style="height: 1200px; overflow-y: auto; width: fit-content;">
    <h2 class="mb-4">Create Timetable Assignment</h2>

    <form method="POST" action="{{ route('timetable_assignments.store') }}">
        @csrf

        <div class="mb-3">
            <label>Day</label>
            <select name="day" class="form-control">
                @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                    <option value="{{ $day }}">{{ $day }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Time Slot</label>
            <select name="time_slot_id" class="form-control">
                @foreach ($timeSlots as $slot)
                    <option value="{{ $slot->id }}">{{ $slot->start_time }} - {{ $slot->end_time }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Teacher</label>
            <select name="teacher_id" class="form-control">
                @foreach ($teachers as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->first_name }} {{$teacher->last_name}}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Class</label>
            <select name="class_id" class="form-control">
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->class_name_in_words }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Subject</label>
            <select name="subject_id" class="form-control">
                @foreach ($subjects as $sub)
                    <option value="{{ $sub->id }}">{{ $sub->subject}}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">Assign</button>
    </form>
</div>
@endsection
