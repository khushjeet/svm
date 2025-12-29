<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Teacher Admin Dashboard">
    <meta name="author" content="">

    <title>Teacher Admin - Dashboard</title>

    <!-- Bootstrap Core CSS -->
    <link href="{{ asset('teacher_dash_css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('teacher_dash_css/sb-admin.css') }}" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="{{ asset('teacher_dash_css/plugins/morris.css') }}" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="{{ asset('teacher_dash_css/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">

    <style>
        /* Small extra styling to make cards and panels pop */
        .stat-card { padding: 20px; border-radius: 8px; color: #fff; }
        .bg-primary-light { background: linear-gradient(45deg,#2e6da4,#337ab7); }
        .bg-success-light { background: linear-gradient(45deg,#3c763d,#5cb85c); }
        .bg-warning-light { background: linear-gradient(45deg,#8a6d3b,#f0ad4e); }
        .bg-danger-light { background: linear-gradient(45deg,#a94442,#d9534f); }
        .quick-actions .btn { margin-right:8px; margin-bottom:8px; }
        .announcement { border-left:4px solid #337ab7; padding:10px; margin-bottom:8px; background:#f7f7f9 }
        @media (max-width:767px) { .stat-card { text-align:center } }
    </style>

</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#">Teacher Admin</a>
            </div>

            <!-- Top Menu Items -->
            <ul class="nav navbar-right top-nav">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('logout') }}" class="btn btn-outline-danger me-2"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                🔒 Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>

            </ul>

            <!-- Sidebar Menu Items - These collapse to the responsive navigation menu on small screens -->
            <div class="collapse navbar-collapse navbar-ex1-collapse">
                <ul class="nav navbar-nav side-nav">
                    <li class="active">
                        <a href="index"><i class="fa fa-fw fa-dashboard"></i> Dashboard</a>
                    </li>
                    <li>
                        <a href="{{ route('portal.teacher.attendance.view') }}"><i class="fa fa-fw fa-bar-chart-o"></i> Attendance</a>
                    </li>
                    <li>
                        <a href=""><i class="fa fa-fw fa-table"></i> Assigned Classes</a>
                    </li>
                    <li>
                        <a href=""><i class="fa fa-fw fa-book"></i> Assignments</a>
                    </li>
                    <li>
                        <a href=""><i class="fa fa-fw fa-users"></i> Students</a>
                    </li>
                    <li>
                        <a href=""><i class="fa fa-fw fa-file"></i> Reports / Export</a>
                    </li>
                </ul>
            </div>
            <!-- /.navbar-collapse -->
        </nav>

        <div id="page-wrapper">

            <div class="container-fluid">

                <!-- Page Heading -->
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header">
                            Dashboard <small>Statistics Overview</small>
                        </h1>
                        <ol class="breadcrumb">
                            <li class="active">
                                <i class="fa fa-dashboard"></i> Dashboard
                            </li>
                        </ol>
                    </div>
                </div>
                <!-- /.row -->

                <!-- Quick Stats Row -->
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-card bg-primary-light">
                            <div class="row">
                                <div class="col-xs-8">
                                    <h3 id="totalStudents">120</h3>
                                    <p>Total Students</p>
                                </div>
                                <div class="col-xs-4 text-right">
                                    <i class="fa fa-users fa-3x"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="stat-card bg-success-light">
                            <div class="row">
                                <div class="col-xs-8">
                                    <h3 id="presentToday">98</h3>
                                    <p>Present Today</p>
                                </div>
                                <div class="col-xs-4 text-right">
                                    <i class="fa fa-check fa-3x"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="stat-card bg-warning-light">
                            <div class="row">
                                <div class="col-xs-8">
                                    <h3 id="absentToday">22</h3>
                                    <p>Absent Today</p>
                                </div>
                                <div class="col-xs-4 text-right">
                                    <i class="fa fa-times fa-3x"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="stat-card bg-danger-light">
                            <div class="row">
                                <div class="col-xs-8">
                                    <h3 id="pendingRequests">2</h3>
                                    <p>Pending Requests</p>
                                </div>
                                <div class="col-xs-4 text-right">
                                    <i class="fa fa-exclamation fa-3x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.row -->

                <!-- Main Content Row -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title"><i class="fa fa-calendar"></i> Today's Schedule</h3>
                            </div>
                            <div class="panel-body">
                                <table class="table table-striped table-responsive">
                                    <thead>
                                        <tr>
                                            <th>Time</th>
                                            <th>Class</th>
                                            <th>Section</th>
                                            <th>Subject</th>
                                            <th>Room</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>09:00 - 09:45</td>
                                            <td>10th Grade</td>
                                            <td>A</td>
                                            <td>Mathematics</td>
                                            <td>101</td>
                                        </tr>
                                        <tr>
                                            <td>10:00 - 10:45</td>
                                            <td>11th Grade</td>
                                            <td>B</td>
                                            <td>Physics</td>
                                            <td>310</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title"><i class="fa fa-bullhorn"></i> Recent Announcements</h3>
                            </div>
                            <div class="panel-body">
                                <div class="announcement">
                                    <strong>Exam Schedule Released</strong>
                                    <div><small>Published: 2025-11-01</small></div>
                                    <p>Final exam schedule for Term 1 is published. Please check the exam portal.</p>
                                </div>
                                <div class="announcement">
                                    <strong>Parent Meeting</strong>
                                    <div><small>Published: 2025-10-28</small></div>
                                    <p>Parent teacher meeting on 2025-11-20 at 2:00 PM in the auditorium.</p>
                                </div>

                                <button class="btn btn-primary" data-toggle="modal" data-target="#addAnnouncementModal"><i class="fa fa-plus"></i> Add Announcement</button>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-4">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title"><i class="fa fa-tasks"></i> Quick Actions</h3>
                            </div>
                            <div class="panel-body quick-actions">
                                <a href="" class="btn btn-success btn-block"><i class="fa fa-check-square-o"></i> Take Attendance</a>
                                <a href="" class="btn btn-info btn-block"><i class="fa fa-upload"></i> Upload Assignment</a>
                                <a href="" class="btn btn-warning btn-block"><i class="fa fa-envelope"></i> Message Parents</a>
                                <a href="" class="btn btn-default btn-block"><i class="fa fa-file-excel-o"></i> Export CSV / PDF</a>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h3 class="panel-title"><i class="fa fa-line-chart"></i> Attendance Trend (7 days)</h3>
                            </div>
                            <div class="panel-body">
                                <!-- Placeholder for chart. Integrate Morris/Chart.js and feed API data -->
                                <div id="attendanceTrend" style="height:200px; text-align:center; line-height:200px; color:#999;">Chart placeholder</div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- /.row -->

            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- /#page-wrapper -->

    </div>
    <!-- /#wrapper -->

    <!-- Add Announcement Modal -->
    <div id="addAnnouncementModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="" method="POST">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Add Announcement</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Message</label>
                            <textarea name="message" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Visible To</label>
                            <select name="visible_to" class="form-control">
                                <option value="all">All</option>
                                <option value="class">Class</option>
                                <option value="parents">Parents</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Publish</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="{{ asset('teacher_js/jquery.js') }}"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="{{ asset('teacher_js/bootstrap.min.js') }}"></script>

    <script>
        // small JS placeholders for dynamic values (replace with API calls)
        document.addEventListener('DOMContentLoaded', function() {
            // Example: fetch('/api/teacher/dashboard-stats') ...
        });
    </script>
</body>

</html>
