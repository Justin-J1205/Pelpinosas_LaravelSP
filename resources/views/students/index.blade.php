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
            @foreach ($samples as $id => $sample)
            <tr>
                <td>{{ $sample['name'] }}</td>
                <td>{{ $sample['course'] }}</td>
                <td>{{ $sample['year'] }}</td>
                <td>
                    <x-buttons :url="url('/students/'.$id)">View</x-buttons>
                    <x-buttons :url="url('/students/'.$id.'/edit')">Edit</x-buttons>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>