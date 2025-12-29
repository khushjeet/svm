@extends('layouts.app')

@section('content_one')
<div class="container" style="width: fit-content; height: 1200px;">
    <h2>Fee Details</h2>
    <p><strong>Student:</strong> {{ $studentFee->student->name }}</p>
    <p><strong>Class:</strong> {{ $studentFee->class->name }}</p>
    <p><strong>Fee Type:</strong> {{ $studentFee->feeType->name }}</p>
    <p><strong>Amount:</strong> ${{ number_format($studentFee->amount, 2) }}</p>
    <p><strong>Month:</strong> {{ $studentFee->month }}</p>
    <p><strong>Status:</strong> {{ $studentFee->status }}</p>
    <a href="{{ route('student_fees.index') }}" class="btn btn-secondary">Back to List</a>
</div>
@endsection
