<x-layout>
    <x-slot:title>Home</x-slot:title>

    <h2>Welcome to the Student Portal</h2>

    <p>
        This is a test system that simulates a student portal. It shows a list of students.
    </p>

    <x-buttons :url="route('students.index')">
        View Student List
    </x-buttons>
</x-layout>