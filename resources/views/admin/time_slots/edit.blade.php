@extends('layouts.app')

@section('content_one')
<div class="container" style="height: 1200px; overflow-y: auto; width: fit-content;">
    <h2>Edit Time Slot</h2>
    <form method="POST" action="{{ route('time_slots.update', $timeSlot->id) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Slot Label</label>
            <input type="text" name="slot_label" value="{{ $timeSlot->slot_label }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Start Time</label>
            <input type="time" name="start_time" value="{{ $timeSlot->start_time }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>End Time</label>
            <input type="time" name="end_time" value="{{ $timeSlot->end_time }}" class="form-control" required>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_break" value="1" class="form-check-input" {{ $timeSlot->is_break ? 'checked' : '' }}>
            <label class="form-check-label">Is Break?</label>
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
