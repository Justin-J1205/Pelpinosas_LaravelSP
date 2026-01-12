@extends('layout')

@section('content')
    <h2>Student List</h2>

    <a href="{{ route('students.create') }}">
        <button type="button">Add New Student</button>
    </a>
    
    <br><br>

    <table border="1" cellpadding="8" style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr>
                <th>Name</th>
                <th>Course</th>
                <th>Year Level</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($samples as $id => $sample)
            <tr>
                <td>{{ $sample['name'] }}</td>
                <td>{{ $sample['course'] }}</td>
                <td>{{ $sample['year'] }}</td>
                <td>
                    <a href="{{ url('/students/'.$id) }}">View</a> | 
                    <a href="{{ url('/students/'.$id.'/edit') }}">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection