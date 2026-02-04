<x-layout>
    <x-slot:title>Student List</x-slot:title>

    <x-buttons :url="route('students.create')">
        Add New Student
    </x-buttons>
    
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
            @foreach ($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->course }}</td>
                <td>{{ $student->year }}</td>
                <td>
                    <x-buttons :url="route('students.show', $student->id)">View</x-buttons>
                    <x-buttons :url="route('students.edit', $student->id)">Edit</x-buttons>
                    
                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="cursor:pointer;">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>