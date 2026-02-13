<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;

class AdminStudentController extends Controller
{
    /**
     * Display all students across all teachers.
     */
    public function index()
    {
        $students = Student::with('teacher')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.students.index', compact('students'));
    }

    /**
     * Show a student's detail.
     */
    public function show(Student $student)
    {
        $student->load('teacher', 'readingSessions');

        return view('admin.students.show', compact('student'));
    }
}