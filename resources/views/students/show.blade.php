@extends('layout')

@section('content')
    <h1>Student Profile</h1>

    @if ($student)
        <p><strong>Name:</strong> {{ $student['name'] }}</p>
        <p><strong>Email:</strong> {{ $student['email'] }}</p>
        <p><strong>Course:</strong> {{ $student['course'] }}</p>
        <p><strong>Year Level:</strong> {{ $student['year'] }}</p>
    @else
        <p>Student not found.</p>
    @endif

    <br>

    <a href="{{ route('students.index') }}">
        <button type="button">Back to Student List</button>
    </a>
@endsection