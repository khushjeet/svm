@extends('layouts.app')

@section('content_one')
<div class="container" style="width: fit-content; height: 1200px;">
    <h2>Edit Fee Structure</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('fee_structures.update', $feeStructure->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <select name="sclass_id" class="form-control">
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $feeStructure->sclass_id == $class->id ? 'selected' : '' }}>
                        {{ $class->class_name_in_words }}
                    </option>
                @endforeach
            </select>


            <div class="col-md-4 mb-3">
                <label for="academic_year_id" class="form-label">Academic Year</label>
                <select name="academic_year_id" class="form-control">
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}" {{ $feeStructure->academic_year_id == $year->id ? 'selected' : '' }}>
                            {{ $year->year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="fee_type" class="form-label">Fee Type</label>
                <input type="text" name="fee_type" class="form-control" required  value="{{$feeStructure->fee_type}}">
            </div>
        </div>

        <div class="row">
            @foreach(['april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december', 'january', 'february', 'march'] as $month)
                <div class="col-md-3 mb-3">
                    <label for="{{ $month }}" class="form-label">{{ ucfirst($month) }} Fee</label>
                    <input type="number" name="{{ $month }}" class="form-control" value="{{ $feeStructure->$month }}" required>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary mt-3">Update</button>
    </form>
</div>
@endsection
