@extends('layouts.app')

@section('content_one')
<div class="container" style="height:1200px; overflow-y: auto;width: fit-content;">
    <h2>Add New Mapping</h2>

    <form method="POST" action="{{ route('teacher-class-subjects.store') }}">
        @csrf
        <div class="mb-3">
            <label>Teacher</label>
            <select name="teacher_id" class="form-control" required>
                <option value="">Select</option>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->first_name }} {{ $teacher->last_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Class</label>
            <select name="class_id" class="form-control" required>
                <option value="">Select</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->class_name_in_words }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Subject</label>
            <select name="subject_id" class="form-control" required>
                <option value="">Select</option>
                @foreach($subjects as $sub)
                    <option value="{{ $sub->id }}">{{ $sub->subject }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">Save</button>
    </form>
</div>
@endsection
