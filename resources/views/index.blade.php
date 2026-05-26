<!DOCTYPE html>
<html>
<head>
    <title>Student Validation</title>
</head>
<body>

    <h1>Add Student</h1>

    <form method="POST" action="/students">
        @csrf

        <label>Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}"><br>

        <label>Email:</label><br>
        <input type="text" name="email" value="{{ old('email') }}"><br>

        <label>Age:</label><br>
        <input type="text" name="age" value="{{ old('age') }}"><br><br>

        <button type="submit">Submit</button>
    </form>

    <h2>Students</h2>
    <ul>
        @foreach($students as $student)
            <li>{{ $student->name }} - {{ $student->email }} - {{ $student->age }}</li>
        @endforeach
    </ul>

</body>
</html>