<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Display a listing of the teacher's students.
     */
    public function index()
    {
        $students = Student::where('teacher_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('teacher.students.index', compact('students'));
    }

    /**
     * Show the form for adding a new student.
     */
    public function create()
    {
        return view('teacher.students.create');
    }

    /**
     * Store a newly created student.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'grade_level'   => 'required|string|max:50',
            'age'           => 'nullable|integer|min:4|max:18',
            'notes'         => 'nullable|string|max:1000',
        ]);

        Student::create([
            'teacher_id'  => Auth::id(),
            'name'        => $validated['name'],
            'grade_level' => $validated['grade_level'],
            'age'         => $validated['age'] ?? null,
            'notes'       => $validated['notes'] ?? null,
            'status'      => 'on_track',
        ]);

        return redirect()->route('teacher.students')
            ->with('success', 'Student added successfully!');
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student)
    {
        $this->authorizeStudent($student);

        $sessions = $student->readingSessions()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('teacher.students.show', compact('student', 'sessions'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        $this->authorizeStudent($student);

        return view('teacher.students.edit', compact('student'));
    }

    /**
     * Update the specified student.
     */
    public function update(Request $request, Student $student)
    {
        $this->authorizeStudent($student);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'grade_level' => 'required|string|max:50',
            'age'         => 'nullable|integer|min:4|max:18',
            'notes'       => 'nullable|string|max:1000',
            'status'      => 'required|in:on_track,needs_support',
        ]);

        $student->update($validated);

        return redirect()->route('teacher.students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified student.
     */
    public function destroy(Student $student)
    {
        $this->authorizeStudent($student);

        $student->delete();

        return redirect()->route('teacher.students')
            ->with('success', 'Student removed successfully.');
    }

    /**
     * Ensure the authenticated teacher owns this student.
     */
    private function authorizeStudent(Student $student)
    {
        if ($student->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}