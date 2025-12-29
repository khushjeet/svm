@extends('layouts.app')

@section('content_one')
<div class="container" style="width: fit-content; height: 1200px;">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
            <h3>Add New Class</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('sclass.sclass_store') }}" method="POST">
                @csrf
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="class_name_in_words" class="form-label">Class Name (Words):</label>
                            <input type="text" id="class_name_in_words" name="class_name_in_words" class="form-control" placeholder="Enter class name in words" required>
                        </div>

                        

                        <div class="form-group mb-3">
                            <label for="no_of_students" class="form-label">Number of Students:</label>
                            <input type="number" id="no_of_students" name="no_of_students" class="form-control" placeholder="Enter maximum number of students" required>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="class_name_in_number" class="form-label">Class Name (Number):</label>
                            <input type="text" id="class_name_in_number" name="class_name_in_number" class="form-control" placeholder="Enter class name in number" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="class_code" class="form-label">Class Code:</label>
                            <input type="text" id="class_code" name="class_code" class="form-control" placeholder="Enter class code" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="no_of_subject" class="form-label">Number of Subjects:</label>
                            <input type="text" id="no_of_subject" name="no_of_subject" class="form-control" placeholder="Enter number of subjects" required>
                        </div>
                    </div>
                </div>
                <!-- Full Width Row for Teacher Names -->
                <button type="submit" class="btn btn-primary w-100">Submit</button>
            </form>
        </div>
    </div>
</div>
@endsection
