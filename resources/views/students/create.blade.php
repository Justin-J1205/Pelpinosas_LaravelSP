<x-layout>
    <x-slot:title>Add a Student</x-slot:title>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <label>Student Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Student Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Student Course:</label><br>
        <input type="text" name="course" required><br><br>

        <label>Student Year-Level:</label><br>
        <input type="number" name="year" required><br><br>

        <button type="submit">Add Student</button>
        
        <x-buttons :url="route('students.index')">
            Cancel
        </x-buttons>
    </form>
</x-layout>