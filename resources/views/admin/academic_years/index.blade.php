@extends('layouts.app')

@section('content_one')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


<div class="container" style="width: fit-content; height:1200px;">
    <h1>Academic Year Management</h1>
    <a href="{{ route('academic_years.create') }}" class="btn btn-primary mb-3">Add Academic Year</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Year</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($academicYears as $academicYear) <!-- Ensure this matches the controller variable -->
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $academicYear->year }}</td>
        <td>{{ $academicYear->status }}</td>
        <td>
            <a href="{{ route('academic_years.edit', $academicYear->id) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('academic_years.destroy', $academicYear->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </td>
    </tr>
@endforeach

        </tbody>
    </table>
</div>
@endsection
