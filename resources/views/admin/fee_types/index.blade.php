@extends('layouts.app')

@section('content_one')
<div class="container" style="max-width: 40%; height: 1200px;">
    <h2>Fee Types</h2>
    <a href="{{ route('fee_types.create') }}" class="btn btn-success mb-3">Add New Fee Type</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($feeTypes as $fee)
            <tr>
                <td>{{ $fee->name }}</td>
                <td>
                    <a href="{{ route('fee_types.edit', $fee->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('fee_types.destroy', $fee->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this fee type?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
