@extends('layouts.app')

@section('content_one')
    <div class="content-body" style="height: 1200px">
        <!-- row -->
        <div class="container-fluid">

            <div class="row">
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
                                        $pastDate = Carbon::now()->subDays(20);
                                        $pastTotal = Student::where('created_at', '<=', $pastDate)->count();
                                        $percentageIncrease =
                                            $pastTotal > 0 ? (($currentTotal - $pastTotal) / $pastTotal) * 100 : 0;
                                    @endphp
                                    <div class="media-body text-white">
                                        <p class="mb-1">Total Students</p>
                                        <h3 class="text-white">{{ $currentTotal }}</h3>
                                        <div class="progress mb-2 bg-white">
                                            <div class="progress-bar progress-animated bg-light"
                                                style="width: {{ round($percentageIncrease) }}%"></div>
                                        </div>
                                        <small>{{ round($percentageIncrease, 2) }}% Increase in 20 Days</small>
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
                                        $pastDate = Carbon::now()->subDays(25);
                                        $newStudents = Student::where('created_at', '>=', $pastDate)->count();
                                        $oldStudents = Student::where('created_at', '<', $pastDate)->count();
                                        $percentageIncrease =
                                            $oldStudents > 0 ? ($newStudents / $oldStudents) * 100 : 0;
                                    @endphp
                                    <div class="media-body text-white">
                                        <p class="mb-1">New Students</p>
                                        <h3 class="text-white">{{ $newStudents }}</h3>
                                        <div class="progress mb-2 bg-white">
                                            <div class="progress-bar progress-animated bg-light"
                                                style="width: {{ min(round($percentageIncrease), 100) }}%"></div>
                                        </div>
                                        <small>{{ round($percentageIncrease, 2) }}% Increase in 25 Days</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Total Class --}}
                    @php $totalSclass = App\Models\Sclass::count(); @endphp
                    <div class="col-xl-3 col-xxl-3 col-sm-6">
                        <div class="widget-stat card bg-secondary">
                            <div class="card-body">
                                <div class="media">
                                    <span class="mr-3"><i class="la la-graduation-cap"></i></span>
                                    <div class="media-body text-white">
                                        <p class="mb-1">Total Class</p>
                                        <h3 class="text-white">{{ $totalSclass }}</h3>
                                        <div class="progress mb-2 bg-white">
                                            <div class="progress-bar progress-animated bg-light"
                                                style="width: {{ min(round($percentageIncrease), 100) }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Total Expected Fee --}}

                    @php
                        $sclasses = App\Models\Sclass::orderBy('id')->get();
                    @endphp

                    <div class="col-xl-3 col-xxl-3 col-sm-6">
                        <div class="widget-stat card bg-secondary">
                            <div class="card-body">
                                <div class="media">
                                    <span class="mr-3"><i class="la la-graduation-cap"></i></span>
                                    <div class="media-body text-white">

                                        <p class="mb-1">Total Expected Fee</p>
                                        <h3 class="text-white">₹{{ number_format($totalFee, 2) }}</h3>

                                        {{-- From Date --}}
                                        <div class="mt-3">
                                            <label class="text-white">From:</label>
                                            <input type="date" name="from_date" value="2025-04-01"
                                                class="bg-transparent border-0 text-white p-0"
                                                style="appearance: none; cursor: pointer; font-size: 0.9rem;"
                                                onfocus="this.showPicker()">
                                        </div>

                                        {{-- To Date --}}
                                        <div class="mt-2">
                                            <label class="text-white">To:</label>
                                            <input type="date" name="to_date" value="{{ now()->toDateString() }}"
                                                class="bg-transparent border-0 text-white p-0"
                                                style="appearance: none; cursor: pointer; font-size: 0.9rem;"
                                                onfocus="this.showPicker()">
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                <div class="row">
                    {{-- Paid Fee --}}
                    <div class="col-xl-3 col-xxl-3 col-sm-6">
                        <div class="widget-stat card bg-warning">
                            <div class="card-body">
                                <div class="media">
                                    <span class="mr-3"><i class="la la-money"></i></span>
                                    <div class="media-body text-white">
                                        @php $paidFee = App\Models\StudentFee::sum('amount'); @endphp
                                        <p class="mb-1">Paid Fee</p>
                                        <h3 class="text-white">₹{{ number_format($paidFee, 2) }}</h3>
                                        <div class="progress mb-2 bg-white">
                                            <div class="progress-bar progress-animated bg-light"
                                                style="width: {{ min(round($percentageIncrease), 100) }}%"></div>
                                        </div>
                                        <small>{{ round($percentageIncrease, 2) }}% of Total Collected</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Unpaid Fee --}}
                    <div class="col-xl-3 col-xxl-3 col-sm-6">
                        <div class="widget-stat card bg-warning">
                            <div class="card-body">
                                <div class="media">
                                    <span class="mr-3"><i class="la la-user"></i></span>
                                    <div class="media-body text-white">
                                        @php $unpaid = number_format($totalFee - $paidFee, 2); @endphp
                                        <p class="mb-1">Unpaid Fee</p>
                                        <h3 class="text-white">₹{{ $unpaid }}</h3>
                                        <div class="progress mb-2 bg-white">
                                            <div class="progress-bar progress-animated bg-light"
                                                style="width: {{ min(round($percentageIncrease), 100) }}%"></div>
                                        </div>
                                        <small>{{ round($percentageIncrease, 2) }}% Increase in 25 Days</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-xl-3 col-xxl-3 col-sm-6">
                        <!-- Make the entire card clickable -->
                        <div class="widget-stat card bg-danger" style="cursor: pointer;" data-bs-toggle="modal"
                            data-bs-target="#expensesModal">
                            <div class="card-body">
                                <div class="media">
                                    <span class="me-3"><i class="la la-inr fs-2 text-white"></i></span>
                                    <div class="media-body text-white">
                                        <p class="mb-1" onclick="location.href='{{ route('expenses.create') }}'">
                                            Expenses
                                        </p>

                                        @php
                                            $fromDate = Carbon::now()->subDays(30)->startOfDay();
                                            $toDate = Carbon::now()->endOfDay();
                                            $totalExpenses = App\Models\Expense::whereBetween('created_at', [
                                                $fromDate,
                                                $toDate,
                                            ])->sum('amount');
                                        @endphp

                                        <h3 class="text-white">₹ {{ number_format($totalExpenses, 2) }}</h3>

                                        <!-- Date Range Display -->
                                        <small>
                                            From: {{ $fromDate->format('M d, Y') }}<br>
                                            To: {{ $toDate->format('M d, Y') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- Remaing Fees  --}}
                    <div class="col-xl-3 col-xxl-3 col-sm-6">
                        <div class="widget-stat card bg-danger">
                            <div class="card-body">
                                <div class="media">
                                    <span class="mr-3"><i class="la la-inr"></i></span>
                                    @php
                                        $thirtyDaysAgo = Carbon::now()->subDays(30);
                                        $recentFees = App\Models\StudentFee::where(
                                            'created_at',
                                            '>=',
                                            $thirtyDaysAgo,
                                        )->sum('amount');
                                        $oldFees = App\Models\StudentFee::where('created_at', '<', $thirtyDaysAgo)->sum(
                                            'amount',
                                        );
                                        $percentageIncrease = $oldFees > 0 ? ($recentFees / $oldFees) * 100 : 0;
                                        $totalAmount = $recentFees + $oldFees;
                                    @endphp
                                    <div class="media-body text-white">
                                        <p class="mb-1">Remaining Amount</p>
                                        @php
                                            $remainingAmount = $paidFee - $totalExpenses;
                                        @endphp
                                        <h3 class="text-white">{{ number_format($remainingAmount, 2) }}</h3>
                                        <div class="progress mb-2 bg-white">
                                            <div class="progress-bar progress-animated bg-light"
                                                style="width: {{ min(round($percentageIncrease), 100) }}%"></div>
                                        </div>
                                        <small>{{ round($percentageIncrease, 2) }}% Increase in 30 Days</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Duplicate (You can optionally remove this) --}}
                </div>


                <div class="content-body" style="height: 100vh; overflow-y: auto; width: fit-content;">
                    <div class="container-fluid mt-5">
                        <div class="row justify-content-center">

                            <!-- Line Chart: Paid Fee History -->
                            <div class="col-xl-6 col-xxl-6 col-lg-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header text-center">
                                        <h3 class="card-title">Paid Fee History</h3>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="paidFeeLineChart" height="300"></canvas>
                                    </div>
                                </div>
                            </div>

                            <!-- Doughnut Chart: Amount Overview -->
                            <div class="col-xl-6 col-xxl-6 col-lg-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header text-center">
                                        <h3 class="card-title">Amount Overview</h3>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="amountDonutChart" height="300"></canvas>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endsection

            <!-- Chart.js CDN -->
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    fetch("/dashboard/paid-fee-history")
                        .then(response => response.json())
                        .then(data => {
                            // Line Chart
                            const ctxLine = document.getElementById('paidFeeLineChart').getContext('2d');
                            new Chart(ctxLine, {
                                type: 'line',
                                data: {
                                    labels: data.map(entry => entry.date),
                                    datasets: [{
                                        label: 'Paid Amount',
                                        data: data.map(entry => parseFloat(entry.total)),
                                        borderColor: '#5b73e8',
                                        backgroundColor: 'rgba(91, 115, 232, 0.2)',
                                        tension: 0.4,
                                        fill: true
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });

                            // Donut Chart
                            const ctxDonut = document.getElementById('amountDonutChart').getContext('2d');
                            new Chart(ctxDonut, {
                                type: 'doughnut',
                                data: {
                                    labels: ['Paid', 'Unpaid', 'Expenses', 'Remaining'],
                                    datasets: [{
                                        data: [
                                            {{ $paidFee }},
                                            {{ $unpaidFee }},
                                            {{ $totalExpenses }},
                                            {{ $remainingAmount }}
                                        ],
                                        backgroundColor: ['#34c38f', '#f1b44c', '#f46a6a', '#556ee6'],
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    cutout: '70%',
                                    plugins: {
                                        legend: {
                                            position: 'bottom'
                                        }
                                    }
                                }
                            });
                        });
                });
            </script>
