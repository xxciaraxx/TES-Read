<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;

class AdminReportController extends Controller
{
    /**
     * Display all reports across all teachers.
     */
    public function index()
    {
        $reports = Report::with(['teacher', 'student'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.reports.index', compact('reports'));
    }

    /**
     * Show a specific report.
     */
    public function show(Report $report)
    {
        $report->load('teacher', 'student');

        return view('admin.reports.show', compact('report'));
    }
}