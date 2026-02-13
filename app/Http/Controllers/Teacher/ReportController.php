<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Display a listing of reports.
     */
    public function index()
    {
        $reports = Report::where('teacher_id', Auth::id())
            ->with('student')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('teacher.reports.index', compact('reports'));
    }

    /**
     * Show the form for creating a new report.
     */
    public function create()
    {
        $students = Student::where('teacher_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('teacher.reports.create', compact('students'));
    }

    /**
     * Store a newly created report.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'  => 'required|exists:students,id',
            'title'       => 'required|string|max:255',
            'period'      => 'required|string|max:100',
            'summary'     => 'required|string|max:2000',
            'strengths'   => 'nullable|string|max:1000',
            'areas'       => 'nullable|string|max:1000',
            'goals'       => 'nullable|string|max:1000',
        ]);

        // Ensure the student belongs to this teacher
        $student = Student::findOrFail($validated['student_id']);
        if ($student->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        Report::create([
            'teacher_id' => Auth::id(),
            ...$validated,
        ]);

        return redirect()->route('teacher.reports')
            ->with('success', 'Report created successfully!');
    }

    /**
     * Display the specified report.
     */
    public function show(Report $report)
    {
        $this->authorizeReport($report);

        $report->load('student');

        return view('teacher.reports.show', compact('report'));
    }

    /**
     * Remove the specified report.
     */
    public function destroy(Report $report)
    {
        $this->authorizeReport($report);

        $report->delete();

        return redirect()->route('teacher.reports')
            ->with('success', 'Report deleted.');
    }

    /**
     * Ensure the authenticated teacher owns this report.
     */
    private function authorizeReport(Report $report)
    {
        if ($report->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}