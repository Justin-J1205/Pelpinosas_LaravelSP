@extends('layout')

@section('content')
    <h1>Edit Student</h1>

    @if ($student)
    <form>
        <label>Student Name:</label><br>
        <input type="text" value="{{ $student['name'] }}"><br><br>

        <label>Student Email:</label><br>
        <input type="email" value="{{ $student['email'] }}"><br><br>

        <label>Student Course:</label><br>
        <input type="text" value="{{ $student['course'] }}"><br><br>

        <label>Student Year-Level:</label><br>
        <input type="text" value="{{ $student['year'] }}"><br><br>

        <button type="button">Update</button>
        
        <a href="{{ route('students.index') }}">
            <button type="button">Cancel</button>
        </a>
    </form>
    @else
        <p>Student not found.</p>
        <a href="{{ route('students.index') }}">Back to List</a>
    @endif
@endsection