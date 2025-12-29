@extends('layouts.app')

@section('content_one')
<div class="container" style="max-width: 1200px;">
    <h2 class="mb-3">Edit Student Registration</h2>

    <!-- Flash messages -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->has('update_error'))
        <div class="alert alert-danger">{{ $errors->first('update_error') }}</div>
    @endif

    <form method="POST" action="{{ route('students.update', $student->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- show general validation errors -->
        @if ($errors->any() && !$errors->has('update_error'))
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Academic Info -->
        <div class="row">
            <div class="form-group col-md-3">
                <label>Academic Year</label>
                <select name="academic_year" class="form-control">
                    @foreach ($academic_years as $year)
                        <option value="{{ $year->year }}"
                            {{ old('academic_year', $student->academic_year) == $year->year ? 'selected' : '' }}>
                            {{ $year->year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-3">
                <label>Admission Number</label>
                <input type="text" name="admission_number" value="{{ old('admission_number', $student->admission_number) }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>Admission Date</label>
                <input type="date" name="admission_date" value="{{ old('admission_date', $student->admission_date) }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>DOB</label>
                <input type="date" name="dob" value="{{ old('dob', $student->dob) }}" class="form-control">
            </div>
        </div>

        <!-- Name / Gender / Blood -->
        <div class="row mt-2">
            <div class="form-group col-md-3">
                <label>First Name</label>
                <input type="text" name="first_name" value="{{ old('first_name', $student->first_name) }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>Last Name</label>
                <input type="text" name="last_name" value="{{ old('last_name', $student->last_name) }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option value="">Select</option>
                    <option value="Male" {{ old('gender', $student->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $student->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <div class="form-group col-md-3">
                <label>Blood Group</label>
                <input type="text" name="blood_group" value="{{ old('blood_group', $student->blood_group) }}" class="form-control">
            </div>
        </div>

        <!-- Aadhar + Class -->
        <div class="row mt-2">
            <div class="form-group col-md-3">
                <label>Aadhar Number</label>
                <input type="text" name="aadhar_number" value="{{ old('aadhar_number', $student->aadhar_number) }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>Roll Number</label>
                <input type="text" name="roll_number" value="{{ old('roll_number', $student->roll_number) }}" class="form-control">
            </div>

            <div class="col-md-3 mb-3">
                <label>Class</label>
                <select name="sclass_id" class="form-control" required onchange="updateClassName(this)">
                    <!-- show default option (current) -->
                    <option value="{{ $student->sclass_id }}">
                        {{ $student->sclass->class_name_in_words ?? 'Select Class' }}
                    </option>
                    @foreach ($sclasses as $sclass)
                        <option value="{{ $sclass->id }}" data-name="{{ $sclass->class_name_in_words }}"
                            {{ (int)old('sclass_id', $student->sclass_id) === $sclass->id ? 'selected' : '' }}>
                            {{ $sclass->class_name_in_words }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-3">
                <label>Religion</label>
                <input type="text" name="religion" value="{{ old('religion', $student->religion) }}" class="form-control">
            </div>
        </div>

        <!-- Hidden input to store the class name (class in words). Initialized below by JS -->
        <input type="hidden" name="class" id="classNameInput" value="{{ old('class', $student->class) }}">

        <!-- Parent Info -->
        <h4 class="mt-4">Parent Info</h4>
        <div class="row">
            <div class="form-group col-md-3">
                <label>Father Name</label>
                <input type="text" name="father_name" value="{{ old('father_name', $parent_info->father_name ?? '') }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>Father Email</label>
                <input type="email" name="father_email" value="{{ old('father_email', $parent_info->father_email ?? '') }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>Father Mobile Number</label>
                <input type="text" name="father_mobile_number" value="{{ old('father_mobile_number', $parent_info->father_mobile_number ?? '') }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>Father Occupation</label>
                <input type="text" name="father_occupation" value="{{ old('father_occupation', $parent_info->father_occupation ?? '') }}" class="form-control">
            </div>
        </div>

        <div class="row mt-2">
            <div class="form-group col-md-3">
                <label>Mother Name</label>
                <input type="text" name="mother_name" value="{{ old('mother_name', $parent_info->mother_name ?? '') }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>Mother Email</label>
                <input type="email" name="mother_email" value="{{ old('mother_email', $parent_info->mother_email ?? '') }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>Mother Mobile Number</label>
                <input type="text" name="mother_mobile_number" value="{{ old('mother_mobile_number', $parent_info->mother_mobile_number ?? '') }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>Mother Occupation</label>
                <input type="text" name="mother_occupation" value="{{ old('mother_occupation', $parent_info->mother_occupation ?? '') }}" class="form-control">
            </div>
        </div>

        <!-- Address -->
        <h4 class="mt-4">Address</h4>
        <div class="row">
            <div class="form-group col-md-6">
                <label>Permanent Address</label>
                <input type="text" name="permanent_address" value="{{ old('permanent_address', $address->permanent_address ?? '') }}" class="form-control">
            </div>

            <div class="form-group col-md-6">
                <label>Current Address</label>
                <input type="text" name="current_address" value="{{ old('current_address', $address->current_address ?? '') }}" class="form-control">
            </div>
        </div>

        <!-- Bank Info -->
        <h4 class="mt-4">Bank Info</h4>
        <div class="row">
            <div class="form-group col-md-3">
                <label>Account Number</label>
                <input type="text" name="account_number" value="{{ old('account_number', $bank_info->account_number ?? '') }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>Account Holder Name</label>
                <input type="text" name="account_holder_name" value="{{ old('account_holder_name', $bank_info->account_holder_name ?? '') }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>IFSC Code</label>
                <input type="text" name="ifsc_code" value="{{ old('ifsc_code', $bank_info->ifsc_code ?? '') }}" class="form-control">
            </div>

            <div class="form-group col-md-3">
                <label>Relation with Account Holder</label>
                <input type="text" name="relation_with_acc_holder" value="{{ old('relation_with_acc_holder', $bank_info->relation_with_acc_holder ?? '') }}" class="form-control">
            </div>
        </div>

        <!-- Image Upload -->
        <div class="form-group mt-4">
            <label>Profile Image</label><br>
            @if($student->profile_image)
                <div class="mb-2">
                    <img src="{{ asset('uploads/'.$student->profile_image) }}" alt="Image" width="120" class="img-thumbnail">
                </div>
            @endif
            <input type="file" name="profile_image" class="form-control-file">
            @if($errors->has('profile_image'))
                <small class="text-danger">{{ $errors->first('profile_image') }}</small>
            @endif
        </div>

        <button type="submit" class="btn btn-primary mt-3">Update</button>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3 ml-2">Cancel</a>
    </form>
</div>

<!-- Inline script to initialize / update the hidden class name -->
@section('scripts')
<script>
    // set the hidden class input from the currently selected option on load
    document.addEventListener('DOMContentLoaded', function () {
        const sclassSelect = document.querySelector('select[name="sclass_id"]');
        if (sclassSelect) {
            // If there's an explicitly selected option with data-name, use it
            const selectedOpt = sclassSelect.options[sclassSelect.selectedIndex];
            const name = selectedOpt ? selectedOpt.getAttribute('data-name') : null;
            if (name) {
                document.getElementById('classNameInput').value = name;
            } else {
                // if not, try to find a selected option with data-name (for cases the initial <option> was rendered without data-name)
                const optWithData = sclassSelect.querySelector('option[data-name]');
                if (optWithData) {
                    document.getElementById('classNameInput').value = optWithData.getAttribute('data-name');
                }
            }
        }
    });

    // updateClassName called on change of select
    function updateClassName(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const className = selectedOption.getAttribute('data-name') || '';
        document.getElementById('classNameInput').value = className;
    }
</script>
@endsection

@endsection
