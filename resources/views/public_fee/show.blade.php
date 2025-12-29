<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fee History - {{ $student->first_name }} {{ $student->last_name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff; color: #111; }
        .summary-card { max-width: 900px; margin: 18px auto; }
        .no-print { margin-bottom: 12px; }
        @media print {
            .no-print { display: none !important; }
            table { font-size: 12px; }
        }
        .badge-today { background: #e9f7ef; color: #0b7a3d; font-weight:600; border-radius:6px; padding:6px 10px; }
    </style>
</head>
<body>
@php
use Carbon\Carbon;

/*
  Behavior:
  - Always compute due from $feeStart (admission/fee_start_date/earliest receipt) up to today.
  - Walk month-by-month from feeStart and count each billing period that begins on/<= today.
  - Optionally prorate the last (current) period instead of counting it fully.
*/

// Today and end-of-day
$today = Carbon::today();
$todayEnd = $today->copy()->endOfDay();

// payments collection & filter up to today
$paymentsCollection = $payments instanceof \Illuminate\Support\Collection ? $payments : collect($payments);
$paymentsToToday = $paymentsCollection->filter(function($p) use ($todayEnd) {
    $created = data_get($p, 'created_at', null);
    if (! $created) return false;
    try { return Carbon::parse($created)->lte($todayEnd); } catch (\Throwable $e) { return false; }
})->values();

$totalPaidToToday = $paymentsToToday->sum(fn($p) => (float) data_get($p, 'amount', 0));

// determine feeStart (prefer explicit, then student, then earliest payment)
$feeStartRaw = null;
if (!empty($fee_start_date)) {
    $feeStartRaw = $fee_start_date;
} elseif (!empty($student->fee_start_date)) {
    $feeStartRaw = $student->fee_start_date;
} elseif (!empty($student->admission_date)) {
    $feeStartRaw = $student->admission_date;
} else {
    $earliestPayment = $paymentsCollection->filter(fn($p) => data_get($p,'created_at'))->sortBy(fn($p) => Carbon::parse(data_get($p,'created_at')))->first();
    $feeStartRaw = $earliestPayment ? data_get($earliestPayment,'created_at') : null;
}

try { $feeStart = $feeStartRaw ? Carbon::parse($feeStartRaw) : null; } catch (\Throwable $e) { $feeStart = null; }

// monthly fee
if (isset($monthly_fee) && is_numeric($monthly_fee)) {
    $monthlyFee = (float) $monthly_fee;
} elseif (!empty($student->monthly_fee) && is_numeric($student->monthly_fee)) {
    $monthlyFee = (float) $student->monthly_fee;
} else {
    $monthlyFee = 0.0;
}

// toggles
$includeFirstMonth = true;       // count the initial period that starts at feeStart
$useProrateCurrentMonth = false; // prorate the last (current) partial period

// Compute total due by iterating periods from feeStart until > today
$totalDueToToday = 0.0;

if ($feeStart && $monthlyFee > 0) {
    $periodStart = $feeStart->copy()->startOfDay();
    $monthsCount = 0;
    $due = 0.0;

    // If feeStart is in future relative to today, no due.
    if ($periodStart->lte($today->copy()->endOfDay())) {
        // Walk month-by-month, each iteration considers the billing period that starts at $periodStart
        while ($periodStart->lte($today)) {
            $periodEnd = $periodStart->copy()->addMonth()->subSecond(); // end of that billing period
            // If period start is <= today, this period is at least partially relevant
            if ($periodStart->lte($today)) {
                $monthsCount++;
                // If we're prorating and this is the final (current) partial period, compute prorated amount
                $nextPeriodStart = $periodStart->copy()->addMonth();
                if ($useProrateCurrentMonth && $nextPeriodStart->gt($today)) {
                    // prorate days between periodStart and nextPeriodStart
                    $daysInPeriod = $periodStart->diffInDays($nextPeriodStart);
                    if ($daysInPeriod <= 0) $daysInPeriod = 1;
                    $daysElapsed = $periodStart->diffInDays($today->copy()->startOfDay());
                    $daysElapsed = min($daysElapsed, $daysInPeriod);
                    $proratedAmount = ($monthlyFee / $daysInPeriod) * $daysElapsed;
                    $due += $proratedAmount;
                } else {
                    // count full month
                    $due += $monthlyFee;
                }
            }
            // advance to next period
            $periodStart->addMonth();
        }

        // If includeFirstMonth == false, subtract the first month from count/due
        if (!$includeFirstMonth) {
            // But only subtract if we actually counted at least one month
            if ($monthsCount > 0) {
                $monthsCount = max(0, $monthsCount - 1);
                // adjust due accordingly: if we prorated and first month was prorated, best to recompute simple:
                // recompute due by summing from the second month start:
                $due = 0.0;
                $periodStart2 = $feeStart->copy()->addMonth()->startOfDay();
                while ($periodStart2->lte($today)) {
                    $nextStart = $periodStart2->copy()->addMonth();
                    if ($useProrateCurrentMonth && $nextStart->gt($today)) {
                        $daysInPeriod = $periodStart2->diffInDays($nextStart);
                        if ($daysInPeriod <= 0) $daysInPeriod = 1;
                        $daysElapsed = $periodStart2->diffInDays($today->copy()->startOfDay());
                        $daysElapsed = min($daysElapsed, $daysInPeriod);
                        $due += ($monthlyFee / $daysInPeriod) * $daysElapsed;
                    } else {
                        $due += $monthlyFee;
                    }
                    $periodStart2->addMonth();
                }
            }
        }

        $totalDueToToday = round($due, 2);
    } else {
        // feeStart in future => no due yet
        $totalDueToToday = 0.0;
    }
} else {
    // fallback to controller-provided totalDue (all-time) or zero
    $totalDueToToday = isset($totalDue) ? (float) $totalDue : 0.0;
}

// pending (till today)
$pendingToToday = round($totalDueToToday - $totalPaidToToday, 2);

// original totals
$originalTotalPaid = isset($totalPaid) ? (float) $totalPaid : $paymentsCollection->sum(fn($p) => (float) data_get($p,'amount',0));
$originalTotalDue = isset($totalDue) ? (float) $totalDue : $totalDueToToday;
@endphp

    <div class="container summary-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="mb-0">Fee History</h5>
                        <small class="text-muted">
                            Student: {{ $student->first_name }} {{ $student->last_name }}
                            &nbsp; | &nbsp;
                            Roll: {{ $student->roll_number ?? $student->admission_number }}
                        </small>
                        <div style="margin-top:6px;">
                            <span class="badge-today">Showing payments up to: {{ $today->format('d M Y') }}</span>
                            @if($feeStart)
                                <div class="small text-muted mt-1">Fee schedule start: {{ $feeStart->format('d M Y') }} · Monthly: ₹{{ number_format($monthlyFee,2) }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="text-end">
                        <button class="btn btn-outline-secondary btn-sm no-print" onclick="window.print()">Print</button>
                    </div>
                </div>

                <div class="alert alert-warning">
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Total Paid (till {{ $today->format('d M Y') }}):</strong><br>
                            <span>₹{{ number_format($totalPaidToToday, 2) }}</span>
                        </div>
                    </div>

                    @if($originalTotalPaid !== $totalPaidToToday)
                        <div class="row mt-2">
                            <div class="col-12">
                                <small class="text-muted">* Original total paid (all records): ₹{{ number_format($originalTotalPaid, 2) }}</small>
                            </div>
                        </div>
                    @endif
                </div>

                <h6 class="mt-3">Payment History</h6>

                <div class="mb-2 no-print">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search payments (shows only until {{ $today->format('d M Y') }})...">
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered text-center" id="paymentHistoryTable">
                        <thead class="table-light">
                            <tr>
                                <th>Payment Mode</th>
                                <th>Fee Type</th>
                                <th>Amount (₹)</th>
                                <th>Remark</th>
                                <th>Month</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($paymentsToToday as $p)
                                <tr>
                                    <td>{{ data_get($p, 'payment_mode', '') }}</td>
                                    <td>{{ data_get($p, 'fee_type', '') }}</td>
                                    <td>{{ number_format((float) data_get($p, 'amount', 0), 2) }}</td>
                                    <td>{{ data_get($p, 'remarks', '') }}</td>
                                    <td>{{ data_get($p, 'month', '') }}</td>
                                    <td>
                                        @php $dt = data_get($p,'created_at', null); @endphp
                                        {{ $dt ? \Carbon\Carbon::parse($dt)->format('d M Y, h:i A') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">No payments found up to {{ $today->format('d M Y') }}.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <p class="text-muted small mt-3">If you believe this is incorrect, please contact the school administration.</p>
            </div>
        </div>
    </div>

<script>
document.getElementById('searchInput')?.addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#paymentHistoryTable tbody tr');
    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>
</body>
</html>
