<!DOCTYPE html>
<html>

<head>
    <title>{{ $course->title }}</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
            background: #f4f4f4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        th {
            background: #9b59b6;
            color: white;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #3498db;
        }
    </style>
</head>

<body>

    <a class="back" href="/courses">← Back to Courses</a>

    <h1>Course : {{ $course->title }}</h1>
    <p><strong>Course ID :</strong> {{ $course->id }}</p>

    <h2>Students enrolled in this course</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->age }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No students in this course.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>
