<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Fee Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4" style="height: 100vh; overflow-y: auto; width: fit-content;">
        <div class="card">
            <div class="card-header bg-light">
                <h4 class="mb-0">Student Fee Detail</h4>
            </div>
            <div class="card-body">

                <!-- Collect Fee Button -->
                <a href="{{ route('fees.collect', $student->id) }}" class="btn btn-success mb-3">
                    Collect Fee
                </a>

                <!-- Student Information -->
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td><strong>Student's Name:</strong> {{ $student->first_name }} {{ $student->last_name }}
                            </td>
                            <td><strong>Academic Year:</strong> {{ $student->academic_year }}</td>
                        </tr>
                        <tr>
                            <td><strong>Admission Number:</strong> {{ $student->admission_number }}</td>
                            <td><strong>Class:</strong> {{ $student->class }}</td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Father's Name:</strong>
                                @php
                                    $parentInfo = \App\Models\ParentInformation::where(
                                        'student_id',
                                        $student->id,
                                    )->first();
                                @endphp
                                {{ $parentInfo ? $parentInfo->father_name : 'N/A' }}
                            </td>
                            <td><strong>Admission Date:</strong> {{ $student->admission_date }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- Fee Types -->
                <h5 class="mt-4">Fee Types</h5>
                <table class="table table-bordered text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Fee Types</th>
                            <th>April</th>
                            <th>May</th>
                            <th>June</th>
                            <th>July</th>
                            <th>August</th>
                            <th>September</th>
                            <th>October</th>
                            <th>November</th>
                            <th>December</th>
                            <th>January</th>
                            <th>February</th>
                            <th>March</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $class = \App\Models\Sclass::where('class_name_in_words', $student->class)->first();
                        @endphp

                        @foreach (\App\Models\FeeStructure::where('sclass_id', $class->id)->get() as $fee_type)
                            <tr>
                                <td>{{ $fee_type->fee_type }}</td>
                                <td>{{ $fee_type->april }}</td>
                                <td>{{ $fee_type->may }}</td>
                                <td>{{ $fee_type->june }}</td>
                                <td>{{ $fee_type->july }}</td>
                                <td>{{ $fee_type->august }}</td>
                                <td>{{ $fee_type->september }}</td>
                                <td>{{ $fee_type->october }}</td>
                                <td>{{ $fee_type->november }}</td>
                                <td>{{ $fee_type->december }}</td>
                                <td>{{ $fee_type->january }}</td>
                                <td>{{ $fee_type->february }}</td>
                                <td>{{ $fee_type->march }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Payment History -->
                <h5 class="mt-4">Payment History</h5>

                <!-- Search Input -->
                <div class="mb-3">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search Payment History...">
                </div>

                <table class="table table-bordered text-center" id="paymentHistoryTable">
                    <thead class="table-light">
                        <tr>
                            <th>Payment Mode</th>
                            <th>Fee Type</th>
                            <th>Amount</th>
                            <th>Remark</th>
                            <th>Month</th>
                            <th>Date</th>
                            <th>Print</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (\App\Models\StudentFee::where('student_id', $student->id)->get() as $feeHistory)
                            <tr>
                                <td>{{ $feeHistory->payment_mode }}</td>
                                <td>{{ $feeHistory->fee_type }}</td>
                                <td>{{ $feeHistory->amount }}</td>
                                <td>{{ $feeHistory->remarks }}</td>
                                <td>{{ $feeHistory->month }}</td>
                                <td>{{ $feeHistory->created_at }}</td>
                                <td>
                                    {{-- Uncomment to enable printing --}}
                                    {{-- <a href="{{ route('fees.print', $feeHistory->id) }}" class="btn btn-primary btn-sm">Print</a> --}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <script>
                    document.getElementById('searchInput').addEventListener('keyup', function() {
                        let filter = this.value.toLowerCase();
                        let rows = document.querySelectorAll('#paymentHistoryTable tbody tr');

                        rows.forEach(row => {
                            let text = row.textContent.toLowerCase();
                            row.style.display = text.includes(filter) ? '' : 'none';
                        });
                    });
                </script>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
