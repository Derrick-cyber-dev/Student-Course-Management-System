<!DOCTYPE html>
<html>

<head>
    <title>Edit Student</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
        }

        input,
        select {
            padding: 8px;
            margin: 8px 0;
            display: block;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        button {
            padding: 10px 20px;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <h1> Edit Student</h1>

    <form action="/students/{{ $student->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name :</label>
        <input type="text" name="name" value="{{ $student->name }}" required>

        <label>Age :</label>
        <input type="number" name="age" value="{{ $student->age }}" required>

        <label>Course :</label>
        <select name="id_courses" required>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" {{ $student->id_courses == $course->id ? 'selected' : '' }}>
                    {{ $course->title }}
                </option>
            @endforeach
        </select>

        <button type="submit">Update Student</button>
    </form>

    <br>
    <a href="/students">← Back to Students</a>

</body>

</html>
