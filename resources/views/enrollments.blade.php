<!DOCTYPE html>
<html>
<head>
    <title>Enrollments List</title>
</head>
<body>
    <h2>All Enrollments</h2>

    @if($enrollments->count() > 0)
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Enrollment ID</th>
                    <th>Student Name</th>
                    <th>Course Name</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enrollments as $enroll)
                    <tr>
                        <td>{{ $enroll->id }}</td>
                        <td>{{ $enroll->student->name }}</td>
                        <td>{{ $enroll->course->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No Enrollments Found</p>
    @endif

</body>
</html>
