<div class="row">
    {{-- Total Students --}}
    <div class="col-xl-3 col-xxl-3 col-sm-6">
        <div class="widget-stat card bg-primary">
            <div class="card-body">
                <div class="media">
                    <span class="mr-3"><i class="la la-users"></i></span>
                    @php
                        use Carbon\Carbon;
                        use App\Models\Student;

                        $currentTotal = Student::count();
                        $pastDate1 = Carbon::now()->subDays(20);
                        $pastTotal = Student::where('created_at', '<=', $pastDate1)->count();
                        $percentageIncrease1 = ($pastTotal > 0) ? (($currentTotal - $pastTotal) / $pastTotal) * 100 : 0;
                    @endphp
                    <div class="media-body text-white">
                        <p class="mb-1">Total Students</p>
                        <h3 class="text-white">{{ $currentTotal }}</h3>
                        <div class="progress mb-2 bg-white">
                            <div class="progress-bar progress-animated bg-light" style="width: {{ round($percentageIncrease1) }}%"></div>
                        </div>
                        <small>{{ round($percentageIncrease1, 2) }}% Increase in 20 Days</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- New Students --}}
    <div class="col-xl-3 col-xxl-3 col-sm-6">
        <div class="widget-stat card bg-warning">
            <div class="card-body">
                <div class="media">
                    <span class="mr-3"><i class="la la-user"></i></span>
                    @php
                        $pastDate2 = Carbon::now()->subDays(25);
                        $newStudents = Student::where('created_at', '>=', $pastDate2)->count();
                        $oldStudents = Student::where('created_at', '<', $pastDate2)->count();
                        $percentageIncrease2 = ($oldStudents > 0) ? ($newStudents / $oldStudents) * 100 : 0;
                    @endphp
                    <div class="media-body text-white">
                        <p class="mb-1">New Students</p>
                        <h3 class="text-white">{{ $newStudents }}</h3>
                        <div class="progress mb-2 bg-white">
                            <div class="progress-bar progress-animated bg-light" style="width: {{ min(round($percentageIncrease2), 100) }}%"></div>
                        </div>
                        <small>{{ round($percentageIncrease2, 2) }}% Increase in 25 Days</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Remaining Balance --}}
    @php $totalSclass = App\Models\Sclass::count(); @endphp
    <div class="col-xl-3 col-xxl-3 col-sm-6">
        <div class="widget-stat card bg-secondary">
            <div class="card-body">
                <div class="media">
                    <span class="mr-3"><i class="la la-graduation-cap"></i></span>
                    <div class="media-body text-white">
                        <p class="mb-1">Remaining Balance</p>
                        <h3 class="text-white">{{ $totalSclass }}</h3>
                        <div class="progress mb-2 bg-white">
                            <div class="progress-bar progress-animated bg-light" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Expenses --}}
    <div class="col-xl-3 col-sm-6">
        <div class="widget-stat card bg-success">
            <div class="card-body">
                <div class="media">
                    <span class="mr-3"><i class="la la-inr"></i></span>
                    <div class="media-body text-white">
                        <p class="mb-1">Expenses</p>
                        <h3 class="text-white">{{ number_format($paid) }}</h3>
                        {{-- <small>{{ Carbon::parse($startDate)->format('M Y') }} - {{ Carbon::parse($endDate)->format('M Y') }}</small> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Fee --}}
    <div class="col-xl-3 col-sm-6">
        <div class="widget-stat card bg-danger">
            <div class="card-body">
                <div class="media">
                    <span class="mr-3"><i class="la la-inr"></i></span>
                    <div class="media-body text-white">
                        <p class="mb-1">Total Fee</p>
                        <h3 class="text-white">{{ number_format($unpaid) }}</h3>
                        {{-- <small>{{ Carbon::parse($startDate)->format('M Y') }} - {{ Carbon::parse($endDate)->format('M Y') }}</small> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Paid Fee --}}
    <div class="col-xl-3 col-sm-6">
        <div class="widget-stat card bg-primary">
            <div class="card-body">
                <div class="media">
                    <span class="mr-3"><i class="la la-inr"></i></span>
                    <div class="media-body text-white">
                        <p class="mb-1">Paid Fee</p>
                        <h3 class="text-white">{{ number_format($total) }}</h3>
                        <small>Total (Paid + Unpaid)</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Unpaid Fee --}}
    <div class="col-xl-3 col-sm-6">
        <div class="widget-stat card bg-warning">
            <div class="card-body">
                <div class="media">
                    <span class="mr-3"><i class="la la-inr"></i></span>
                    <div class="media-body text-white">
                        <p class="mb-1">Unpaid Fee</p>
                        <h3 class="text-white">{{ number_format($remaining) }}</h3>
                        <small>All-time Unpaid</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Remaining Fee --}}
    @php
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        $recentFees = App\Models\StudentFee::where('created_at', '>=', $thirtyDaysAgo)->sum('amount');
        $oldFees = App\Models\StudentFee::where('created_at', '<', $thirtyDaysAgo)->sum('amount');
        $totalAmount = $recentFees + $oldFees;
        $percentageIncrease3 = ($oldFees > 0) ? ($recentFees / $oldFees) * 100 : 0;
    @endphp
    <div class="col-xl-3 col-xxl-3 col-sm-6">
        <div class="widget-stat card bg-danger">
            <div class="card-body">
                <div class="media">
                    <span class="mr-3"><i class="la la-inr"></i></span>
                    <div class="media-body text-white">
                        <p class="mb-1">Remaining Fee</p>
                        <h3 class="text-white">{{ number_format($totalAmount) }}</h3>
                        <div class="progress mb-2 bg-white">
                            <div class="progress-bar progress-animated bg-light" style="width: {{ min(round($percentageIncrease3), 100) }}%"></div>
                        </div>
                        <small>{{ round($percentageIncrease3, 2) }}% Increase in 30 Days</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
