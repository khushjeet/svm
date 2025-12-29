
@extends('layouts.app')

@section('content_one')
<div class="container" style="width: fit-content; height: 1200px;">
    <h1>Add Section</h1>

    <form action="{{ route('sections.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Section Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter Section Name (e.g., A, B, C)" required>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('sections.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
