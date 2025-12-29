@extends('layouts.app')

@section('content_one')
<div class="container" style="height: 1200px; overflow-y: auto; width: fit-content;">
    <h2>Create Time Slot</h2>
    <form method="POST" action="{{ route('time_slots.store') }}">
        @csrf
        <div class="mb-3">
            <label>Slot Label</label>
            <input type="text" name="slot_label" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Start Time</label>
            <input type="time" name="start_time" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>End Time</label>
            <input type="time" name="end_time" class="form-control" required>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_break" value="1" class="form-check-input">
            <label class="form-check-label">Is Break?</label>
        </div>
        <button class="btn btn-success">Submit</button>
    </form>
</div>
@endsection
