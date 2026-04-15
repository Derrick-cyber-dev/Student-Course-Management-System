<!DOCTYPE html>
<html>

<head>
    <title>All Courses</title>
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
            background: #3498db;
            color: white;
        }

        .btn {
            padding: 6px 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
    </style>
</head>

<body>

    <h1>All Courses</h1>

    <!-- ADD COURSE FORM -->
    <form action="/courses" method="POST">
        @csrf
        <input type="text" name="title" placeholder="Course title" required>
        <button class="btn" style="background:#2ecc71; color:white;">➕ Add Course</button>
    </form>

    <br>

    <!-- COURSES TABLE -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>
                        <a href="/course/{{ $course->id }}">{{ $course->title }}</a>
                    </td>
                    <td>
                        <form action="/courses/{{ $course->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn" style="background:red; color:white;">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>
    <a href="/students"> Go to Students</a>
</body>

</html>
