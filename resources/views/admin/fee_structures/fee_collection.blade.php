@extends("layouts.app")

@section("content_one")
<div class="container" style="margin-top: auto; height: 1200px; width: 1200px;">
    <h1>Student Fee Collection</h1>
    <h4 class="mt-3 text-success">Total Fee Collected: ₹{{ number_format($totalAmount, 2) }}</h4>

    <!-- Filters Section -->
    <div class="filters mt-4">
        <form method="GET" action="">
            <div class="row">
                <div class="col-md-2">
                    <label for="class">Class</label>
                    <select name="class" id="class" class="form-control">
                        <option value="">Select Class</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->class_name_in_number }}" {{ request('class') == $class->class_name_in_number ? 'selected' : '' }}>
                                {{ $class->class_name_in_words }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="academic_year">Academic Year</label>
                    <select name="academic_year" id="academic_year" class="form-control">
                        <option value="">Select Year</option>
                        @foreach ($academicYears as $year)
                            <option value="{{ $year->id }}" {{ request('academic_year') == $year->id ? 'selected' : '' }}>
                                {{ $year->year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="month">Month</label>
                    <select name="month" id="month" class="form-control">
                        <option value="">Select Month</option>
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $m, 10)) }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="fee_type">Fee Type</label>
                    <select name="fee_type" id="fee_type" class="form-control">
                        <option value="">Select Fee Type</option>
                        @foreach ($feeTypes as $feeType)
                            <option value="{{ $feeType->fee_type }}" {{ request('fee_type') == $feeType->fee_type ? 'selected' : '' }}>
                                {{ $feeType->fee_type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="date_type">Filter By Date</label>
                    <select name="date_type" id="date_type" class="form-control">
                        <option value="">Select Date</option>
                        <option value="today" {{ request('date_type') == 'today' ? 'selected' : '' }}>Today</option>
                        <option value="this_week" {{ request('date_type') == 'this_week' ? 'selected' : '' }}>This Week</option>
                        <option value="this_month" {{ request('date_type') == 'this_month' ? 'selected' : '' }}>This Month</option>
                        <option value="this_year" {{ request('date_type') == 'this_year' ? 'selected' : '' }}>This Year</option>
                        <option value="last_month" {{ request('date_type') == 'last_month' ? 'selected' : '' }}>Last Month</option>
                        <option value="last_year" {{ request('date_type') == 'last_year' ? 'selected' : '' }}>Last Year</option>
                        <option value="custom" {{ request('date_type') == 'custom' ? 'selected' : '' }}>Custom Date</option>
                    </select>
                </div>
            </div>

            <!-- Custom Date Range Inputs -->
            <div class="row mt-3" id="custom-date-range" style="display: none;">
                <div class="col-md-3">
                    <label for="start_date">Start Date</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="end_date">End Date</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Graph Section -->
    <div class="graph mt-5">
        <h3>Fee Collection Graph</h3>
        <canvas id="feeCollectionGraph" style="max-height: 400px;"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const months = @json($months);
    const amounts = @json($amounts);

    const ctx = document.getElementById('feeCollectionGraph').getContext('2d');
    const feeCollectionGraph = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Fee Collection (₹)',
                data: amounts,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Show/hide custom date range inputs
    function toggleCustomDateRange() {
        const dateType = document.getElementById('date_type').value;
        const customRange = document.getElementById('custom-date-range');
        customRange.style.display = (dateType === 'custom') ? 'flex' : 'none';
    }

    document.getElementById('date_type').addEventListener('change', toggleCustomDateRange);

    // On page load
    document.addEventListener('DOMContentLoaded', toggleCustomDateRange);
</script>
@endsection
