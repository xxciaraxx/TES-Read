<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    /**
     * Display all classes.
     */
    public function index()
    {
        $classes = SchoolClass::with(['teacher', 'students'])
            ->withCount('students')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.classes.index', compact('classes'));
    }

    /**
     * Show form to create a new class.
     */
    public function create()
    {
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();
        $students = Student::orderBy('name')->get();

        return view('admin.classes.create', compact('teachers', 'students'));
    }

    /**
     * Store a newly created class.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'grade_level' => 'required|string|max:50',
            'school_year' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:500',
            'teacher_id'  => 'nullable|exists:users,id',
            'students'    => 'nullable|array',
            'students.*'  => 'exists:students,id',
        ]);

        $class = SchoolClass::create([
            'name'        => $validated['name'],
            'grade_level' => $validated['grade_level'],
            'school_year' => $validated['school_year'] ?? null,
            'description' => $validated['description'] ?? null,
            'teacher_id'  => $validated['teacher_id'] ?? null,
        ]);

        if (!empty($validated['students'])) {
            $class->students()->sync($validated['students']);
        }

        return redirect()->route('admin.classes')
            ->with('success', 'Class created and assigned successfully!');
    }

    /**
     * Show a class detail.
     */
    public function show(SchoolClass $class)
    {
        $class->load(['teacher', 'students.readingSessions']);

        return view('admin.classes.show', compact('class'));
    }

    /**
     * Show form to edit a class.
     */
    public function edit(SchoolClass $class)
    {
        $teachers        = User::where('role', 'teacher')->orderBy('name')->get();
        $allStudents     = Student::orderBy('name')->get();
        $enrolledIds     = $class->students()->pluck('students.id')->toArray();

        return view('admin.classes.edit', compact('class', 'teachers', 'allStudents', 'enrolledIds'));
    }

    /**
     * Update a class (including teacher assignment and student roster).
     */
    public function update(Request $request, SchoolClass $class)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'grade_level' => 'required|string|max:50',
            'school_year' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:500',
            'teacher_id'  => 'nullable|exists:users,id',
            'students'    => 'nullable|array',
            'students.*'  => 'exists:students,id',
        ]);

        $class->update([
            'name'        => $validated['name'],
            'grade_level' => $validated['grade_level'],
            'school_year' => $validated['school_year'] ?? null,
            'description' => $validated['description'] ?? null,
            'teacher_id'  => $validated['teacher_id'] ?? null,
        ]);

        // Sync students (removes old, adds new)
        $class->students()->sync($validated['students'] ?? []);

        return redirect()->route('admin.classes.show', $class)
            ->with('success', 'Class updated successfully!');
    }

    /**
     * Delete a class.
     */
    public function destroy(SchoolClass $class)
    {
        $class->students()->detach();
        $class->delete();

        return redirect()->route('admin.classes')
            ->with('success', 'Class deleted.');
    }

    /**
     * Assign or reassign a teacher to a class (quick action).
     */
    public function assignTeacher(Request $request, SchoolClass $class)
    {
        $request->validate([
            'teacher_id' => 'nullable|exists:users,id',
        ]);

        $class->update(['teacher_id' => $request->teacher_id]);

        return redirect()->route('admin.classes.show', $class)
            ->with('success', 'Teacher assigned successfully!');
    }
}