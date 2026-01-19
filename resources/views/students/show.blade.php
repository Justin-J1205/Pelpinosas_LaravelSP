<x-layout>
    <x-slot:title>Student Profile - {{ $student['name'] ?? 'Not Found' }}</x-slot:title>

    @if ($student)
        <p><strong>Name:</strong> {{ $student['name'] }}</p>
        <p><strong>Email:</strong> {{ $student['email'] }}</p>
        <p><strong>Course:</strong> {{ $student['course'] }}</p>
        <p><strong>Year Level:</strong> {{ $student['year'] }}</p>
    @else
        <p>Student not found.</p>
    @endif

    <br>

    <x-buttons :url="route('students.index')">
        Back to Student List
    </x-buttons>
</x-layout>