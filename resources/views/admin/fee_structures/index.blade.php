@extends('layouts.app')

@section('content_one')
<div class="container" style="height: 100vh; overflow-y: auto; width: 100ch;">
    <h2>Fee Structure</h2>

    {{-- Add New Fee Structure --}}
    <a href="{{ route('fee_structures.create') }}" class="btn btn-primary mb-3">Add New Fee Structure</a>

    {{-- Filter Form --}}
    <form method="GET" action="">
        <div class="row">
            <div class="col-md-4">
                <label>Academic Year</label>
                <select name="academic_year_id" class="form-control">
                    <option value="">Select Academic Year</option>
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}">{{ $year->year }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label>Select Class</label>
                <select name="class_id" class="form-control">
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->class_name_in_words }}">{{ $class->class_name_in_words }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <button type="submit" class="btn btn-success mt-4">Filter Data</button>
            </div>
        </div>
    </form>

    {{-- Fee Structure Table --}}
    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>ID</th>
                <th>Academic Year</th>
                <th>Class</th>
                <th>Fee Type</th>
                @for($i = 4; $i <= 15; $i++)
                    <th>{{ date("F", mktime(0, 0, 0, $i, 1)) }}</th>
                @endfor
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($feeStructures as $fee)
                <tr>
                    <td>{{ $fee->id ?? null }}</td>
                    <td>{{ $fee->academicYear->year ?? null }}</td>
                    <td>{{ $fee->sclass->class_name_in_words ?? null }}</td>
                    <td>{{ $fee->fee_type ?? null }}</td>
                    <td>{{ $fee->april ?? null }}</td>
                    <td>{{ $fee->may ?? null }}</td>
                    <td>{{ $fee->june ?? null }}</td>
                    <td>{{ $fee->july ?? null }}</td>
                    <td>{{ $fee->august ?? null }}</td>
                    <td>{{ $fee->september ?? null }}</td>
                    <td>{{ $fee->october ?? null }}</td>
                    <td>{{ $fee->november ?? null }}</td>
                    <td>{{ $fee->december ?? null }}</td>
                    <td>{{ $fee->january ?? null }}</td>
                    <td>{{ $fee->february ?? null }}</td>
                    <td>{{ $fee->march ?? null }}</td>

                    {{-- Edit & Delete Actions --}}
                    <td>
                        <a href="{{ route('fee_structures.edit', $fee->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('fee_structures.destroy', $fee->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
