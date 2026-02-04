<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    /**
     * READ: Display a listing of all students.
     */
    public function index()
    {

        $students = Student::all(); 

        return view('students.index', compact('students'));
    }

    /**
     * CREATE: Show the form for creating a new student.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * CREATE: Store the new student in the database.
     */
    public function store(Request $request)
    {

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }

    /**
     * READ: Display one specific student.
     */
    public function show(string $id)
    {
        $student = Student::findOrFail($id); // Find by ID or show 404 error
        return view('students.show', compact('student'));
    }

    /**
     * UPDATE: Show the form for editing.
     */
    public function edit(string $id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    /**
     * UPDATE: Save the changes.
     */
    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());

        return redirect()->route('students.index');
    }

    /**
     * DELETE: Remove the student.
     */
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index');
    }
}
