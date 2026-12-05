<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
</head>
<body>
    <nav>
        <a href="/students">Students</a> |
        <a href="/courses">Courses</a>
    </nav>
    <hr>
    <h1>Course Details</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <p><strong>ID:</strong> {{ $course->id }}</p>
    <p><strong>Name:</strong> {{ $course->name }}</p>
    <p><strong>Description:</strong> {{ $course->description }}</p>
    <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
    <p><strong>Fee:</strong> {{ $course->fee }}</p>
    <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
    <p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

    <a href="/courses/{{ $course->id }}/edit">Edit Course</a>
    <br>
    <a href="/courses">Back to Courses</a>
</body>
</html>