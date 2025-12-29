@extends('layouts.app')

@section('content_one')
<div class="container">
    <div class="row justify-content-center" style="margin-top: auto; margin-bottom: auto; height: 100%;">
        <div class="col-md-6"> <!-- Adjust width (md-6 means 50%) -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0 text-center">{{ isset($subject) ? 'Edit Subject' : 'Add New Subject' }}</h4>
                </div>
                <div class="card-body">

                    @csrf

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Whoops!</strong> There were some problems:
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Subject Code --}}
                    <div class="mb-3">
                        <label class="form-label">Subject Code</label>
                        <input type="text" name="subject_code" class="form-control"
                            value="{{ old('subject_code', $subject->subject_code ?? '') }}">
                    </div>

                    {{-- Subject --}}
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control"
                            value="{{ old('subject', $subject->subject ?? '') }}">
                    </div>

                    {{-- Class Name (Words) --}}
                    <div class="mb-3">
                        <label class="form-label">Class Name (Words)</label>
                        <input type="text" name="class_name_in_words" class="form-control"
                            value="{{ old('class_name_in_words', $subject->class_name_in_words ?? '') }}">
                    </div>

                    {{-- Class Name (Number) --}}
                    <div class="mb-3">
                        <label class="form-label">Class Name (Number)</label>
                        <input type="text" name="class_name_in_number" class="form-control"
                            value="{{ old('class_name_in_number', $subject->class_name_in_number ?? '') }}">
                    </div>

                    @php
                    $session = App\Models\AcademicYear::all();
                    @endphp
                    {{-- Session --}}
                    <div class="mb-3">
                        <label class="form-label">Session</label>
                        <select name="session" class="form-select">
                            @foreach ($session as $years)
                                <option value="{{ $years->year }}" {{ (old('session', $subject->session ?? '') == $years->year) ? 'selected' : '' }}>
                                    {{ $years->year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success">Save</button>
                        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Back</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
