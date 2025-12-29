<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Indian Public School </title>

    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('frontend/img/ips.jpg') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/jqvmap/css/jqvmap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/chartist/css/chartist.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Summernote -->

    <link href="{{ asset('assets/vendor/summernote/summernote.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.cs') }}s">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/style.cs') }}s">
    <link rel="stylesheet" href="{{ asset('assets/css/skin-3.css') }}">
    	<!-- Datatable -->
        <link href="{{'assets/vendor/datatables/css/jquery.dataTables.min.css'}}" rel="stylesheet">
        <link rel="stylesheet" href="{{'assets/css/style.css'}}">
        	<!-- Pick date -->
    <link rel="stylesheet" href="{{asset('assets/vendor/pickadate/themes/default.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/pickadate/themes/default.date.css')}}">

    {{-- notice board --}}
        <link href="{{ asset('frontend/css/style.css') }}" rel="stylesheet">
        <link href="{{ asset('frontend/css/bootstrap.min.css') }}" rel="stylesheet">



</head>

<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->




    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->

        <div class="nav-header">
            <a href="index.html" class="brand-logo">
                <img class="logo-abbr" src="{{ asset('frontend/img/ips.jpg') }}" alt="">
                <img class="logo-compact" src="{{ asset('frontend/img/ips.jpg') }}" alt="">
                <img class="brand-title" src="{{ asset('frontend/img/ips.jpg') }}" alt="">
            </a>
            <div class="nav-control">
                <div class="hamburger">
                    <span class="line">
                    </span><span class="line">
                    </span><span class="line"></span>
                </div>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->
        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">
                            <div class="search_bar dropdown">
                                <span class="search_icon p-3 c-pointer" data-toggle="dropdown">
                                    <i class="mdi mdi-magnify"></i>
                                </span>
                                <div class="dropdown-menu p-0 m-0">
                                    <form>
                                        <input class="form-control" type="search" placeholder="Search"
                                            aria-label="Search">
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{-- navigation bar start --}}

                        @include('layouts.navigation')

                        {{-- navigation bar end --}}
                    </div>
                </nav>
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="dlabnav">
            <div class="dlabnav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="nav-label first">Main Menu</li>
                    <li><a  class="has-arrow" href="{{route('dashboard')}}" aria-expanded="false">
                            <i class="la la-home"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="la la-user"></i>
                            <span class="nav-text">Subjects</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="{{route('subjects.index')}}">View All Subjects</a></li>
                            <li><a href="{{route('subjects.create')}}">Add New Subjects </a></li>
                            <li><a href="{{route('subjects.create')}}">Create Subjects </a></li>
                        </ul>
                    </li>

                    <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="la la-user"></i>
                            <span class="nav-text">Teachers</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="{{route('teacher.index/teacher')}}">View All Teachers</a></li>
                            <li><a href="{{route('teacher.create')}}">Add New Teacher</a></li>
                            <li><a href="{{route('admin.teacher.leave.requests')}}">Leave Requests</a></li>
                            <li><a href="{{route('admin.teacher.attendance')}}">Attendance</a></li>
                        </ul>
                    </li>
                    <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="la la-users"></i>
                            <span class="nav-text">Students</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="{{route('students.index')}}"> Students List</a></li>
                            <li><a href="{{route('students.create')}}">Admission Form</a></li>

                        </ul>
                    </li>
                    <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                        <i class="la la-graduation-cap"></i>
                        <span class="nav-text">Academic Year</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{route('academic_years.index')}}">View All Year</a></li>
                        <li><a href="{{route('academic_years.create')}}">Add New Year</a></li>
                    </ul>
                </li>
                <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="la la-graduation-cap"></i>
                            <span class="nav-text">Section </span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="{{route('sections.index')}}">View All Section</a></li>
                            <li><a href="{{route('sections.create')}}">Add New Section</a></li>
                        </ul>
                </li>
                                <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="la la-graduation-cap"></i>
                            <span class="nav-text">TimeTable </span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="{{route('time_slots.index')}}">View All Time Slots</a></li>
                            <li><a href="{{route('time_slots.create')}}">Add New Time Slot</a></li>
                            <li><a href="{{route('teacher-class-subjects.create')}}">Add Teacher Class Subject</a></li>
                            <li><a href="{{route('teacher-class-subjects.index')}}">ViewTeacher Class Subject</a></li>
                            <li><a href="{{route('timetable_assignments.index')}}">view Assig Claa to the Teacher</a></li>
                            <li><a href="{{route('timetable_assignments.index')}}">Add Assig Claa to the Teacher</a></li>
                            {{-- /timetable_assignments --}}
                        </ul>
                </li>
                    <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="la la-graduation-cap"></i>
                            <span class="nav-text">Manage Classes</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="{{route('sclass.sclass_index')}}">View All Class</a></li>
                            <li><a href="{{route('sclass.sclass_create')}}">Add New Class</a></li>
                        </ul>
                    </li>

                    <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                        <i class="la la-dollar"></i>
                        <span class="nav-text">Fee Structure</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{route('fee_types.index')}}">View Fee Type</a></li>
                        <li><a href="{{route('fee_types.create')}}">Add Fees Type</a></li>
                        <li><a href="{{route('fee_structures.index')}}">View Fee Structures</a></li>
                        <li><a href="{{route('fee_structures.create')}}">Add Fees Structures</a></li>
                        <li><a href="{{route('managefee.index')}}">View Total Fees Collections</a></li>
                    </ul>
                </li>
                <li><a href="widget-basic.html" aria-expanded="false">
                    <i class="la la-desktop"></i>
                    <span class="nav-text">Website</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{route('sliderbar.sliderbar_index')}}">Slidebar And There Text</a></li>

                    <li><a href="{{route("facilities.index")}}"> School Facilities</a></li>
                    <li><a href="{{route("school_classes.index")}}"> Classes</a></li>
                    <li><a href="{{route("noticeboard.index")}}"> Noticeboard</a></li>

                    <li><a href="{{route('admistratives.index')}}">Administrative</a></li>
                    <li><a href="{{route('popular_teachers.index')}}">Popular Teacher</a></li>
                    <li><a href="{{route('our_toppers.index')}}">Our Toppers</a></li>
                    <li><a href="{{route('about_sections.index')}}">About Us</a></li>
                </ul>

            </li>

                </ul>
            </div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->

        @yield('content_one')
        <!--**********************************
            Content body end
        ***********************************-->


        <!--**********************************
            Footer start
        ***********************************-->
        {{-- <div class="footer">
            <div class="copyright">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0 text-dark">
                    Developed And Maintained by
                    <a href="https://weband.in/" style="  color: inherit;" ><u> Weband Software Technology</u></a> (khushjeet). All Right Reserved (2025)
                </div>
            </div>
        </div> --}}

    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->


    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="{{ asset('assets/vendor/global/global.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom.min.js') }}"></script>
    <script src="{{ asset('assets/js/dlabnav-init.js') }}"></script>

    <!-- Chart sparkline plugin files -->
    <script src="{{ asset('assets/vendor/jquery-sparkline/jquery.sparkline.min.j') }}s"></script>
    <script src="{{ asset('assets/js/plugins-init/sparkline-init.js') }}"></script>

    <!-- Chart Morris plugin files -->
    <script src="{{ asset('assets/vendor/raphael/raphael.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/morris/morris.min.js') }}"></script>

    <!-- Init file -->
    <script src="{{ asset('assets/js/plugins-init/widgets-script-init.js') }}"></script>

    <!-- Demo scripts -->
    <script src="{{ asset('assets/js/dashboard/dashboard.js') }}"></script>

    <!-- Summernote -->
    <script src="{{ asset('assets/vendor/summernote/js/summernote.min.js') }}"></script>
    <!-- Summernote init -->
    <script src="{{ asset('assets/js/plugins-init/summernote-init.js') }}"></script>
    	<!-- Datatable -->
        <script src="{{asset('assets/vendor/datatables/js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('assets/js/plugins-init/datatables.init.js')}}"></script>

    <!-- Svganimation scripts -->
    <script src="{{ asset('assets/vendor/svganimation/vivus.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/svganimation/svg.animation.j') }}s"></script>
    <script src="{{ asset('assets/js/styleSwitcher.js') }}"></script>
    	<!-- pickdate -->
        <script src="{{asset('assets/vendor/pickadate/picker.js')}}"></script>
        <script src="{{asset('assets/vendor/pickadate/picker.time.js')}}"></script>
        <script src="{{asset('assets/vendor/pickadate/picker.date.js')}}"></script>

        <!-- Pickdate -->
        <script src="{{asset('assets/js/plugins-init/pickadate-init.js')}}"></script>



</body>

</html>
