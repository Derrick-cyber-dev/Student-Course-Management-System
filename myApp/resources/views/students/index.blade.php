<!DOCTYPE html>
<html>

<head>
    <title>All Students</title>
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
            background: #e67e22;
            color: white;
        }

        input,
        select {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btn {
            padding: 6px 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <h1>All Students</h1>

    <!-- ADD STUDENT FORM -->
    <form action="/students" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Student name" required>
        <input type="number" name="age" placeholder="Age" required>

        <!-- Course Dropdown -->
        <select name="id_courses" required>
            <option value="">-- Select Course --</option>
            @foreach (App\Models\Course::all() as $course)
                <option value="{{ $course->id }}">{{ $course->title }}</option>
            @endforeach
        </select>

        <button class="btn" style="background:#2ecc71; color:white;">➕ Add Student</button>
    </form>

    <br>

    <!-- STUDENTS TABLE -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->age }}</td>
                    <td>{{ $student->course->title ?? 'No course' }}</td>
                    <td>
                        <!-- EDIT -->
                        <a href="/students/{{ $student->id }}/edit">
                            <button class="btn" style="background:orange; color:white;">Edit</button>
                        </a>

                        <!-- DELETE -->
                        <form action="/students/{{ $student->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn" style="background:red; color:white;"> Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>
    <a href="/courses"> Go to Courses</a>

</body>

</html>
