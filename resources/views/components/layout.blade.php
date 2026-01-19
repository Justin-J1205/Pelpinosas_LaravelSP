<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ $title ?? 'Laravel Project' }}</title>
</head>
<body>
    <nav>
        <a href="/">Home</a> | <a href="/students">Student List</a>
    </nav>
    <hr>

    <h1>{{ $title ?? 'Page Title' }}</h1>

    <div class="content">
        {{ $slot }} 
    </div>
</body>
</html>


