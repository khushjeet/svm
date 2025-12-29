@extends('layouts.app')

@section('content_one')
<div class="container" style="max-width: 40%; height: 1200px;">
    <h2>{{ isset($feeType) ? 'Edit Fee Type' : 'Add Fee Type' }}</h2>

    <form method="POST" action="{{ isset($feeType) ? route('fee_types.update', $feeType->id) : route('fee_types.store') }}">
        @csrf
        @if(isset($feeType)) @method('PUT') @endif

        <div class="mb-3">
            <label>Fee Type Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $feeType->name ?? '') }}" required>
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">{{ isset($feeType) ? 'Update' : 'Submit' }}</button>
    </form>
</div>
@endsection
