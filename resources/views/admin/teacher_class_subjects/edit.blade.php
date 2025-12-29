@extends('layouts.app')

@section('content_one')
<div class="container" style="height: 1200px; overflow-y: auto;width: fit-content;">
    <h2>Edit Mapping</h2>

    <form method="POST" action="{{ route('teacher-class-subjects.update', $teacherClassSubject->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Teacher</label>
            <select name="teacher_id" class="form-control" required>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ $teacher->id == $teacherClassSubject->teacher_id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Class</label>
            <select name="class_id" class="form-control" required>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $class->id == $teacherClassSubject->class_id ? 'selected' : '' }}>{{ $class->class_name_in_words }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Subject</label>
            <select name="subject_id" class="form-control" required>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ $subject->id == $teacherClassSubject->subject_id ? 'selected' : '' }}>{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
