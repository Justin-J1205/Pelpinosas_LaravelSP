<x-layout>
    <x-slot:title>Add a Student</x-slot:title>

    <form>
        <label>Student Name:</label><br>
        <input type="text"><br><br>

        <label>Student Email:</label><br>
        <input type="email"><br><br>

        <label>Student Course:</label><br>
        <input type="text"><br><br>

        <label>Student Year-Level:</label><br>
        <input type="text"><br><br>

        <button type="submit">Add Student</button>
        
        <x-buttons :url="route('students.index')">
            Cancel
        </x-buttons>
    </form>
</x-layout>
