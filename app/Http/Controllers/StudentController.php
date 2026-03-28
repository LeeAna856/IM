<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Display all students
    public function index(Request $request)
    {
        $query = Student::query();

        // Optional search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%");
            });
        }

        // Optional course filter
        if ($request->course) {
            $query->where('course', $request->course);
        }

        $students = $query->get();

        return view('students.index', compact('students'));
    }

    // Show form to create a new student
    public function create()
    {
        return view('students.create');
    }

    // Store new student
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:students',
            'date_of_birth' => 'required|date',
            'gender' => 'required',
            'course' => 'required',
            'year_level' => 'required|integer'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully.');
    }

    // Show form to edit a student
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    // Update a student
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:students,email,' . $id,
            'date_of_birth' => 'required|date',
            'gender' => 'required',
            'course' => 'required',
            'year_level' => 'required|integer'
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student updated successfully.');
    }

    // Delete a student
    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        return redirect()->route('students.index')
                         ->with('success', 'Student deleted successfully.');
    }
}