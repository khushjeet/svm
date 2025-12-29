@extends('layouts.app')

@section('content_one')
    <div class="content-body">
        <!-- row -->
        <div class="container-fluid">

            <div class="row">
                <div class="col-xl-3 col-xxl-3 col-sm-6">
                    <div class="widget-stat card bg-primary">
                        <div class="card-body">
                            <div class="media">
                                <span class="mr-3">
                                    <i class="la la-users"></i>
                                </span>
                                @php
                                    use Carbon\Carbon;
                                    use App\Models\Student;

                                    // Total current students
                                    $currentTotal = Student::count();

                                    // Total students 20 days ago
                                    $pastDate = Carbon::now()->subDays(20);
                                    $pastTotal = Student::where('created_at', '<=', $pastDate)->count();

                                    // Calculate percentage increase
                                    $percentageIncrease = 0;
                                    if ($pastTotal > 0) {
                                        $percentageIncrease = (($currentTotal - $pastTotal) / $pastTotal) * 100;
                                    }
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
                <div class="col-xl-3 col-xxl-3 col-sm-6">
                    <div class="widget-stat card bg-warning">
                        <div class="card-body">
                            <div class="media">
                                <span class="mr-3">
                                    <i class="la la-user"></i>
                                </span>
                                @php

                                    // Date 25 days ago
                                    $pastDate = Carbon::now()->subDays(25);

                                    // Count students created in the last 25 days
                                    $newStudents = Student::where('created_at', '>=', $pastDate)->count();

                                    // Total students before 25 days
                                    $oldStudents = Student::where('created_at', '<', $pastDate)->count();

                                    // Calculate percentage increase
                                    $percentageIncrease = 0;
                                    if ($oldStudents > 0) {
                                        $percentageIncrease = ($newStudents / $oldStudents) * 100;
                                    }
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

                {{-- Total Course --}}
                <div class="col-xl-3 col-xxl-3 col-sm-6">
                    <div class="widget-stat card bg-secondary">
                        <div class="card-body">
                            <div class="media">
                                <span class="mr-3">
                                    <i class="la la-graduation-cap"></i>
                                </span>
                                <div class="media-body text-white">
                                    <p class="mb-1">Total Course</p>
                                    <h3 class="text-white">28</h3>
                                    <div class="progress mb-2 bg-white">
                                        <div class="progress-bar progress-animated bg-light" style="width: 76%"></div>
                                    </div>
                                    <small>76% Increase in 20 Days</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Total Course End Here --}}
                <div class="col-xl-3 col-xxl-3 col-sm-6">
                    <div class="widget-stat card bg-danger">
                        <div class="card-body">
                            <div class="media">
                                <span class="mr-3">
                                    <i class="la la-inr"></i>
                                </span>
                                @php


                                    // Define the date 30 days ago
                                    $thirtyDaysAgo = Carbon::now()->subDays(30);

                                    // Total amount collected in the last 30 days
                                    $recentFees = App\Models\StudentFee::where('created_at', '>=', $thirtyDaysAgo)->sum('amount');

                                    // Total amount collected before 30 days
                                    $oldFees = App\Models\StudentFee::where('created_at', '<', $thirtyDaysAgo)->sum('amount');

                                    // Calculate percentage increase
                                    $percentageIncrease = 0;
                                    if ($oldFees > 0) {
                                        $percentageIncrease = ($recentFees / $oldFees) * 100;
                                    }

                                    // Total overall fee collected
                                    $totalAmount = $recentFees + $oldFees;
                                @endphp

                                <div class="media-body text-white">
                                    <p class="mb-1">Fees Collection</p>
                                    <h3 class="text-white">{{ number_format($totalAmount) }}</h3>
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
                <div class="col-xl-6 col-xxl-6 col-lg-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">University Survey</h3>
                        </div>
                        <div class="card-body">
                            <div id="morris_bar_stalked" class="morris_chart_height" style="height: 300px !important;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-xxl-3 col-sm-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Donught Chart</h3>
                        </div>
                        <div class="card-body">
                            <div id="morris_donught_2" class="morris_chart_height" style="height: 300px !important;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-xxl-3 col-sm-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">University Survey</h3>
                        </div>
                        <div class="card-body">
                            <div id="morris_area" class="morris_chart_height" style="height: 300px !important;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-xxl-4 col-lg-6 col-md-6">
                    <div class="card">
                        <img class="img-fluid" src="images/courses/pic1.jpg" alt="">
                        <div class="card-body">
                            <h4><a href="about-courses.html">Why is Early Education Essential?</a></h4>
                            <ul class="list-group mb-3 list-group-flush">
                                <li class="list-group-item px-0 border-top-0 d-flex justify-content-between"><span
                                        class="mb-0 text-muted">April 23</span>
                                    <a href="javascript:void(0);"><i class="la la-heart-o mr-1"></i><strong>230</strong></a>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <span class="mb-0">Duration :</span><strong>12 Months</strong>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <span class="mb-0">Professor :</span><strong>Jack Ronan</strong>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <span><i
                                            class="fa fa-graduation-cap text-primary mr-2"></i>Student</span><strong>+120</strong>
                                </li>
                            </ul>
                            <a href="about-courses.html" class="btn btn-primary">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-xxl-4 col-lg-6 col-md-6">
                    <div class="card">
                        <img class="img-fluid" src="images/courses/pic2.jpg" alt="">
                        <div class="card-body">
                            <h4><a href="about-courses.html">The Shocking Revelation of Education.</a></h4>
                            <ul class="list-group mb-3 list-group-flush">
                                <li class="list-group-item px-0 border-top-0 d-flex justify-content-between"><span
                                        class="mb-0 text-muted">April 23</span>
                                    <a href="javascript:void(0);"><i
                                            class="la la-heart-o mr-1"></i><strong>230</strong></a>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <span class="mb-0">Duration :</span><strong>12 Months</strong>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <span class="mb-0">Professor :</span><strong>Jimmy Morris</strong>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <span><i
                                            class="fa fa-graduation-cap text-primary mr-2"></i>Student</span><strong>+120</strong>
                                </li>
                            </ul>
                            <a href="about-courses.html" class="btn btn-primary">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-xxl-4 col-lg-6 col-md-6">
                    <div class="card">
                        <img class="img-fluid" src="images/courses/pic3.jpg" alt="">
                        <div class="card-body">
                            <h4><a href="about-courses.html">Five Things Nobody Told You About</a></h4>
                            <ul class="list-group mb-3 list-group-flush">
                                <li class="list-group-item px-0 border-top-0 d-flex justify-content-between"><span
                                        class="mb-0 text-muted">April 23</span>
                                    <a href="javascript:void(0);"><i
                                            class="la la-heart-o mr-1"></i><strong>230</strong></a>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <span class="mb-0">Duration :</span><strong>12 Months</strong>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <span class="mb-0">Professor :</span><strong>Konne Backfield</strong>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between">
                                    <span><i
                                            class="fa fa-graduation-cap text-primary mr-2"></i>Student</span><strong>+120</strong>
                                </li>
                            </ul>
                            <a href="about-courses.html" class="btn btn-primary">Read More</a>
                        </div>
                    </div>
                </div>




            </div>

        </div>
    </div>
@endsection
