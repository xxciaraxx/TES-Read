<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ManageTeacherController extends Controller
{
    /**
     * Display a listing of all teachers.
     */
    public function index()
    {
        $teachers = User::where('role', 'teacher')
            ->withCount('students')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new teacher.
     */
    public function create()
    {
        return view('admin.teachers.create');
    }

    /**
     * Store a newly created teacher.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'teacher',
        ]);

        return redirect()->route('admin.teachers')
            ->with('success', 'Teacher account created successfully!');
    }

    /**
     * Show a specific teacher's detail.
     */
    public function show(User $teacher)
    {
        $this->authorizeTeacher($teacher);

        $teacher->loadCount('students');
        $students = $teacher->students()->orderBy('name')->get();

        return view('admin.teachers.show', compact('teacher', 'students'));
    }

    /**
     * Show the form to edit a teacher.
     */
    public function edit(User $teacher)
    {
        $this->authorizeTeacher($teacher);

        return view('admin.teachers.edit', compact('teacher'));
    }

    /**
     * Update a teacher.
     */
    public function update(Request $request, User $teacher)
    {
        $this->authorizeTeacher($teacher);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $teacher->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $teacher->name  = $validated['name'];
        $teacher->email = $validated['email'];

        if (!empty($validated['password'])) {
            $teacher->password = Hash::make($validated['password']);
        }

        $teacher->save();

        return redirect()->route('admin.teachers.show', $teacher)
            ->with('success', 'Teacher updated successfully!');
    }

    /**
     * Delete a teacher.
     */
    public function destroy(User $teacher)
    {
        $this->authorizeTeacher($teacher);

        $teacher->delete();

        return redirect()->route('admin.teachers')
            ->with('success', 'Teacher removed successfully.');
    }

    /**
     * Ensure the target user is actually a teacher.
     */
    private function authorizeTeacher(User $teacher)
    {
        if ($teacher->role !== 'teacher') {
            abort(403, 'Unauthorized action.');
        }
    }
}