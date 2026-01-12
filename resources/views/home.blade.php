@extends('layout')

@section('content')
    <h2>Welcome to the Student Portal</h2>

    <p>
        This is a test sytem that simulates a student portal. It shows a list of students.
    </p>

    <a href="{{ route('students.index') }}">
        <button type="button">View Student List</button>
    </a>
@endsection