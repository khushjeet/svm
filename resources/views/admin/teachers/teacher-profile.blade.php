@extends('layouts.app')

@section('content_one')
<div class="content-body">
    <div class="container-fluid">

        <!-- Page Title and Breadcrumb -->
        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Professor Details</h4>
                </div>
            </div>
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('teacher.index/teacher') }}">Home</a></li>
                    <li class="breadcrumb-item active">Professor Details</li>
                </ol>
            </div>
        </div>

        <!-- Professor Details Card -->
        <div class="card">
            <div class="card-body">
                <div class="row mb-4">
                    <!-- Profile Image -->
                    <div class="col-md-4 text-center">
                        <label><strong>Profile Image</strong></label><br>
                        <img class="rounded-circle mb-2"
                             src="{{ asset('uploads/' . e($teacher->profile_image)) }}"
                             alt="Profile Image"
                             style="width: 200px; height: 200px; object-fit: cover;">
                    </div>

                    <!-- Document Preview -->
                    <div class="col-md-8">
                        <label><strong>Document Preview</strong></label>
                        @php
                            $docExt = pathinfo('uploads/' . e($teacher->doc), PATHINFO_EXTENSION);
                            $docUrl = asset('uploads/' . e($teacher->doc));
                        @endphp
                        <div style="height: 350px; border: 1px solid #ccc;">
                            @if(in_array($docExt, ['jpg', 'jpeg', 'png', 'gif']))
                                <img src="{{ $docUrl }}" alt="Document Image" style="max-width: 100%; height: 100%; object-fit: contain;">
                            @elseif($docExt === 'pdf')
                                <iframe src="{{ $docUrl }}#toolbar=0&navpanes=0&scrollbar=1"
                                        style="width: 100%; height: 100%; border: none;"></iframe>
                            @else
                                <p class="text-danger p-2">Unsupported document format.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Info Table -->
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered">
                            <tbody>
                                <tr><th>First Name</th><td>{{ $teacher->first_name }}</td></tr>
                                <tr><th>Last Name</th><td>{{ $teacher->last_name }}</td></tr>
                                <tr><th>Email</th><td>{{ $teacher->email }}</td></tr>
                                <tr><th>Mobile Number</th><td>{{ $teacher->mobile_number }}</td></tr>
                                <tr>
                                    <th>Password</th>
                                    <td>
                                        @if(Auth::check() && Auth::user()->role === 'admin')
                                            <div class="d-flex align-items-center">
                                                <input type="password" id="password-field" value="{{ $user->visible_password }}" class="form-control form-control-sm" readonly style="max-width: 200px;">
                                                <button type="button" id="toggle-password" class="btn btn-sm btn-secondary ml-2">Show</button>
                                            </div>
                                        @else
                                            ****
                                        @endif
                                    </td>
                                </tr>
                                <tr><th>Gender</th><td>{{ $teacher->gender }}</td></tr>
                                <tr><th>Designation</th><td>{{ $teacher->designation }}</td></tr>
                                <tr><th>Class</th><td>{{ $teacher->class }}</td></tr>
                                <tr><th>Date of Birth</th><td>{{ $teacher->dob }}</td></tr>
                                <tr><th>Qualifications</th><td>{{ $teacher->qualifications }}</td></tr>
                                <tr><th>Joining Date</th><td>{{ $teacher->joining_date }}</td></tr>
                                <tr><th>Created At</th><td>{{ $teacher->created_at }}</td></tr>
                                <tr><th>Updated At</th><td>{{ $teacher->updated_at }}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="text-right mt-3">
                    <a href="{{ route('teacher.index/teacher') }}" class="btn btn-secondary">Back</a>
                    <a href="{{ route('teacher.edit', $teacher->id) }}" class="btn btn-primary">Edit</a>
                    <button class="btn btn-danger" onclick="if(confirm('Are you sure?')) document.getElementById('delete-form').submit();">Delete</button>

                    <form id="delete-form" action="{{ route('teacher.delete', $teacher->id) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Password Toggle Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('toggle-password');
        const passwordField = document.getElementById('password-field');

        if (toggleBtn && passwordField) {
            toggleBtn.addEventListener('click', function () {
                const isHidden = passwordField.type === 'password';
                passwordField.type = isHidden ? 'text' : 'password';
                toggleBtn.textContent = isHidden ? 'Hide' : 'Show';
            });
        }
    });
</script>
@endsection
