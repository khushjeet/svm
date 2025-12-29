@extends('layouts.app')

@section('content_one')
<div class="container" style="width: fit-content; height: 1200px;">
    <div class="card shadow-lg">
        <div class="card-header bg-warning text-white text-center">
            <h3>Edit Class</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('sclass.update', $sclass->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="class_name_in_words" class="form-label">Class Name (Words):</label>
                            <input type="text" id="class_name_in_words" name="class_name_in_words" class="form-control" value="{{ old('class_name_in_words', $sclass->class_name_in_words) }}" required>
                        </div>


                        <div class="form-group mb-3">
                            <label for="no_of_students" class="form-label">Number of Students:</label>
                            <input type="number" id="no_of_students" name="no_of_students" class="form-control" value="{{ old('no_of_students', $sclass->no_of_students) }}" required>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="class_name_in_number" class="form-label">Class Name (Number):</label>
                            <input type="text" id="class_name_in_number" name="class_name_in_number" class="form-control" value="{{ old('class_name_in_number', $sclass->class_name_in_number) }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="class_code" class="form-label">Class Code:</label>
                            <input type="text" id="class_code" name="class_code" class="form-control" value="{{ old('class_code', $sclass->class_code) }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="no_of_subject" class="form-label">Number of Subjects:</label>
                            <input type="text" id="no_of_subject" name="no_of_subject" class="form-control" value="{{ old('no_of_subject', $sclass->no_of_subject) }}" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-warning w-100">Update</button>
            </form>
        </div>
    </div>
</div>
@endsection
