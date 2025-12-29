@extends('layouts.app')

@section('content_one')
<div class="container" style="width: fit-content; height: 1200px;">
    <h1>Edit Academic Year</h1>

    <form action="{{ route('academic_years.update', $academicYear->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="year" class="form-label">Academic Year</label>
            <input type="text" name="year" class="form-control" value="{{ $academicYear->year }}" required>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="Active" {{ $academicYear->status == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ $academicYear->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('academic_years.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
