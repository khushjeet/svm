<!-- resources/views/teacher/teacher_admin/class_info/index.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Class Wise Info</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Class Wise Teacher & Student Info</h2>

    @if($classes->isEmpty())
        <div class="alert alert-warning mt-4">
            <strong>Note:</strong> Still no classes are allocated to you. Please ask the admin to allocate classes to you.
        </div>
    @else
        <div class="form-group mt-4">
            <label for="class">Select Class</label>

            <select id="class" class="form-select">
                <option value="">-- Select Class --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->class_name_in_words }}</option>
                @endforeach
            </select>
        </div>

        <div id="result" class="mt-5 d-none">
            <h4>Assigned Teachers & Subjects</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Teacher Name</th>
                        <th>Subject</th>
                    </tr>
                </thead>
                <tbody id="teacherTable"></tbody>
            </table>

            <h4>Students in Class</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Roll No</th>
                        <th>Student Name</th>
                    </tr>
                </thead>
                <tbody id="studentTable"></tbody>
            </table>
        </div>
    @endif
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@if(!$classes->isEmpty())
<script>
    $('#class').on('change', function () {
        const classId = $(this).val();

        if (!classId) return;

        $.get("{{ route('class.info.fetch') }}", { class_id: classId }, function (data) {
            $('#result').removeClass('d-none');

            // Teachers
            let teacherHtml = '';
            data.mappings.forEach(item => {
                teacherHtml += `<tr>
                    <td>${item.teacher.first_name} ${item.teacher.last_name}</td>
                    <td>${item.subject.subject}</td>
                </tr>`;
            });
            $('#teacherTable').html(teacherHtml);

            // Students
            let studentHtml = '';
            data.students.forEach(student => {
                studentHtml += `<tr>
                    <td>${student.roll_number}</td>
                    <td>${student.first_name} ${student.last_name}</td>
                </tr>`;
            });
            $('#studentTable').html(studentHtml);
        });
    });
</script>
@endif
</body>
</html>
