@extends('layouts.app')

@section('content_one')
<div class="container" style="max-width: 900px; margin: 20px auto;">
    <h2 class="mb-3">Add Fee Structure</h2>

    <form id="feeStructureForm" action="{{ route('fee_structures.store') }}" method="POST" autocomplete="off">
        @csrf

        <div class="row g-3">
            <div class="col-md-4">
                <label for="class_id" class="form-label">Class <span class="text-danger">*</span></label>
                <select name="class_id" id="class_id" class="form-select" required>
                    <option value="">Choose class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->class_name_in_words }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label for="academic_year_id" class="form-label">Academic Year <span class="text-danger">*</span></label>
                <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                    <option value="">Choose academic year</option>
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}">{{ $year->year }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label for="fee_type" class="form-label">Fee Type <span class="text-danger">*</span></label>
                <select id="fee_type" name="fee_type" class="form-select" required>
                    <option value="">Select Fee Type</option>
                    @foreach($feeTypes as $feeType)
                        <option value="{{ $feeType->name }}">{{ $feeType->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Location/Size (hidden until required) --}}
        <div class="row g-3 mt-2" id="locationSizeContainer" style="display:none;">
            <div class="col-md-6">
                <label for="location_size" class="form-label">Location / Size</label>
                <input type="text" name="location_size" id="location_size" class="form-control" placeholder="Enter location or size (e.g. Yogapatti / 36)">
            </div>
        </div>

        <hr class="my-3">

        <div class="row g-3">
            {{-- Use a single grouped name for month amounts to avoid top-level keys and keep server parsing simple --}}
            @foreach(['april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december', 'january', 'february', 'march'] as $month)
                <div class="col-md-3">
                    <label for="amount_{{ $month }}" class="form-label">{{ ucfirst($month) }}</label>
                    <input type="number" step="0.01" min="0" name="amounts[{{ $month }}]" id="amount_{{ $month }}" class="form-control" placeholder="0.00" value="{{ old('amounts.'.$month, '') }}">
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" id="submitBtn" class="btn btn-primary">Submit</button>
            <a href="{{ route('fee_structures.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const feeTypeSelect = document.getElementById('fee_type');
    const locationSizeContainer = document.getElementById('locationSizeContainer');
    const locationInput = document.getElementById('location_size');

    // canonical list of fee types that need location/size (lowercase for case-insensitive compare)
    const locationSizeTypes = [
        'transport','transport fee','dress','dress fee',
        'sweater','sweater fee','blazer','blazer fee',
        'tai','belt'
    ];

    function checkLocationVisible() {
        const selected = (feeTypeSelect.value || '').trim().toLowerCase();
        if (locationSizeTypes.includes(selected)) {
            locationSizeContainer.style.display = 'flex';
        } else {
            locationSizeContainer.style.display = 'none';
            if (locationInput) locationInput.value = '';
        }
    }

    feeTypeSelect.addEventListener('change', checkLocationVisible);
    // initial check (if old form data exists)
    checkLocationVisible();

    // Prevent accidental double-submit (disable button on submit)
    const form = document.getElementById('feeStructureForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function (e) {
        // Basic client validation: ensure required selects chosen
        if (!document.getElementById('class_id').value) {
            alert('Please choose a class.');
            e.preventDefault();
            return;
        }
        if (!document.getElementById('academic_year_id').value) {
            alert('Please choose an academic year.');
            e.preventDefault();
            return;
        }
        if (!feeTypeSelect.value) {
            alert('Please choose a fee type.');
            e.preventDefault();
            return;
        }

        // disable submit to avoid double click double-post
        submitBtn.disabled = true;
        submitBtn.innerText = 'Submitting...';
        // allow form to submit normally
    });

    // optional: re-enable submit if user navigates back or validation prevents submit
    form.addEventListener('reset', function () {
        submitBtn.disabled = false;
        submitBtn.innerText = 'Submit';
    });
});
</script>
@endsection
