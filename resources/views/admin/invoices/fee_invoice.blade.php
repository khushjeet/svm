@extends('layouts.app')

@section('content_one')
<div class="container" style="width: 1080px; height: fit-content;">
    <div class="card mt-3">
        <div class="card-header text-center bg-warning text-white">
            <h4>Saraswati Shishu Vidya Mandir - Fees Receipt</h4>
        </div>
        <div class="card-body">
            <h5>Student Details:</h5>
            <p><strong>Name:</strong> {{ $student->first_name }} {{ $student->last_name }}</p>
            <p><strong>Roll Number:</strong> {{ $student->roll_number }}</p>
            <p><strong>Class:</strong> {{ $student->class }}</p>
            <p><strong>Date:</strong> {{ now()->format('d M Y') }}</p>

            <h5>Fee Details:</h5>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Fees Type</th>
                        <th>Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = 0;
                        $paidMonths = request()->input('paid_months', []);
                        $index = 1; // Initialize index counter
                    @endphp

                    @foreach($studentFees as $fee)  {{-- Removed $index here --}}
                        @php
                            $feeAmount = 0;
                            $months = [
                                'january' => $fee->january,
                                'february' => $fee->february,
                                'march' => $fee->march,
                                'april' => $fee->april,
                                'may' => $fee->may,
                                'june' => $fee->june,
                                'july' => $fee->july,
                                'august' => $fee->august,
                                'september' => $fee->september,
                                'october' => $fee->october,
                                'november' => $fee->november,
                                'december' => $fee->december
                            ];
                        @endphp

                        @foreach ($months as $month => $amount)  {{-- Iterate through each month for the current fee type --}}
                            @if (in_array($month, $paidMonths) && $amount > 0)
                                <tr>
                                    <td>{{ $index++ }}</td>  {{-- Increment and display the index --}}
                                    <td>{{ $fee->feeType->name ?? 'N/A' }}</td>
                                    <td>₹{{ number_format($amount, 2) }}</td> {{-- Display the amount for THIS month --}}
                                </tr>
                                @php $total += $amount; @endphp {{-- Add the amount to the total --}}
                            @endif
                        @endforeach

                    @endforeach
                </tbody>
            </table>

            <div class="text-right">
                <h4><strong>Total:</strong> ₹{{ number_format($total, 2) }}</h4>
            </div>

            <div class="text-right mt-3">
                <button class="btn btn-primary" onclick="printReceipt()">Print</button>
            </div>
        </div>
    </div>
</div>

<script>
    function printReceipt() {
        const printContents = document.body.innerHTML;
        const receipt = document.querySelector('.container').innerHTML;
        document.body.innerHTML = receipt;
        window.print();
        document.body.innerHTML = printContents;
        window.location.reload();
    }
</script>

@endsection
