@extends('layouts.app')

@section('content_one')
<div class="container" style="height: 1200px; overflow-y: auto; width: fit-content;">
    <h2>Time Slots</h2>
    <a href="{{ route('time_slots.create') }}" class="btn btn-primary mb-3">Add Time Slot</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Label</th>
                <th>Start</th>
                <th>End</th>
                <th>Break?</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($timeSlots as $slot)
                <tr>
                    <td>{{ $slot->slot_label }}</td>
                    <td>{{ $slot->start_time }}</td>
                    <td>{{ $slot->end_time }}</td>
                    <td>{{ $slot->is_break ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('time_slots.edit', $slot->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('time_slots.destroy', $slot->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Del</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
