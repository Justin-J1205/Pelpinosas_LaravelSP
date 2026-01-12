<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal</title>
</head>
<body>

    <header>
        <h1>Student Portal</h1>
        <nav>
            <a href="{{ route('home') }}">Home</a> |
            <a href="{{ route('students.index') }}">Students</a> |
            <a href="{{ route('students.create') }}">Add Student</a>
        </nav>
        <hr>
    </header>

    @yield('content')

</body>
</html>


