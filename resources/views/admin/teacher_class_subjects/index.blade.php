@extends('layouts.app')

@section('content_one')
<div class="container" style="height: 1200px; overflow-y: auto;width: fit-content;">
    <h2>Teacher-Class-Subject Mappings</h2>
    <a href="{{ route('teacher-class-subjects.create') }}" class="btn btn-primary mb-3">Add New Mapping</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Teacher</th>
                <th>Class</th>
                <th>Subject</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mappings as $map)
                <tr>
                    <td>{{ $map->teacher->first_name }} {{ $map->teacher->last_name }}</td>
                    <td>{{ $map->class->class_name_in_words }}</td>
                    <td>{{ $map->subject->subject }}</td>
                    <td>
                        <a href="{{ route('teacher-class-subjects.edit', $map->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('teacher-class-subjects.destroy', $map->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this mapping?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
