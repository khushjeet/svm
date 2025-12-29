@extends('layouts.app')

@section('content_one')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">{{ isset($subject) ? 'Edit Subject' : 'Add New Subject' }}</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ isset($subject) ? route('subjects.update', $subject->id) : route('subjects.store') }}">
                        @csrf
                        @if(isset($subject))
                            @method('PUT')
                        @endif

                        {{-- Validation Errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Whoops!</strong> Please fix the following issues:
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
                                   value="{{ old('subject_code', $subject->subject_code ?? '') }}" required>
                        </div>

                        {{-- Subject Name --}}
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control"
                                   value="{{ old('subject', $subject->subject ?? '') }}" required>
                        </div>

                        @php
                            $classes = App\Models\Sclass::all();
                        @endphp
                        {{-- Class Name in Words --}}
                        <div class="mb-3">
                            <label class="form-label">Class Name (Words)</label>
                            <select name="class_name_in_words" class="form-select" required>
                                <option value="">-- Select Class --</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->class_name_in_words }}" {{ (old('class_name_in_words', $subject->class_name_in_words ?? '') == $class->class_name_in_words) ? 'selected' : '' }}>
                                        {{ $class->class_name_in_words }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        {{-- Class Name in Number --}}
                        <div class="mb-3">
                            <label class="form-label">Class Name (Number)</label>
                            <select name="class_name_in_number" class="form-select" required>
                                <option value="">-- Select Class Number --</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->class_name_in_number }}" {{ (old('class_name_in_number', $subject->class_name_in_number ?? '') == $class->class_name_in_number) ? 'selected' : '' }}>
                                        {{ $class->class_name_in_number }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Session --}}
                        @php
                            $sessions = App\Models\AcademicYear::all();
                        @endphp
                        <div class="mb-3">
                            <label class="form-label">Session</label>
                            <select name="session" class="form-select" required>
                                <option value="">-- Select Session --</option>
                                @foreach ($sessions as $year)
                                    <option value="{{ $year->year }}" {{ (old('session', $subject->session ?? '') == $year->year) ? 'selected' : '' }}>
                                        {{ $year->year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Submit & Back Buttons --}}
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">Save</button>
                            <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
