<x-layout>
    <x-slot:title>Edit Student - {{ $student['name'] ?? 'Not Found' }}</x-slot:title>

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

            <button type="submit">Update</button>
            
            <x-buttons :url="route('students.index')">Cancel</x-buttons>
        </form>
    @else
        <p>Student not found.</p>
        <x-buttons :url="route('students.index')">Back to List</x-buttons>
    @endif
</x-layout>