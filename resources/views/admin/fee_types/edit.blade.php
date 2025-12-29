@extends('layouts.app')

@section('content_one')
    <div class="container" style="width: fit-content; height: 1200px;">
        <h1>Edit Fee Type</h1>
        <a href="{{ route('fee_types.index') }}" class="btn btn-secondary mb-3">Back to Fee Types</a>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('fee_types.update', $feeType->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3" style="width: 600px;">
                <label for="name" class="form-label">Fee Type Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $feeType->name }}" required>
            </div>



            <button type="submit" class="btn btn-primary">Update Fee Type</button>
        </form>
    </div>
@endsection
