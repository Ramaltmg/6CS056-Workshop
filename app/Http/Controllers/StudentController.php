<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('students.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ]);

        Student::create($validated);

        return redirect('/students')
            ->with('success', 'Student created successfully.');
    }

    public function edit(Student $student)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ]);

        $student->update($validated);

        return redirect('/students')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $student->delete();

        return redirect('/students')
            ->with('success', 'Student deleted successfully.');
    }
}
