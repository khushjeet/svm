@extends('layouts.app')

@section('content_one')
<div class="container" style="width: fit-content; height: 1200px;">
    <h1>Add Academic Year</h1>

    <form action="{{ route('academic_years.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="year" class="form-label">Academic Year</label>
            <input type="text" name="year" class="form-control" placeholder="Enter Academic Year (e.g., 2024-2025)" required>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('academic_years.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
