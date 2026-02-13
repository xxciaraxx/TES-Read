<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Admin dashboard.
     */
    public function adminDashboard()
    {
        $totalTeachers  = User::where('role', 'teacher')->count();
        $totalAdmins    = User::where('role', 'admin')->count();
        $totalStudents  = Student::count();
        $totalReports   = Report::count();

        $recentTeachers = User::where('role', 'teacher')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalTeachers',
            'totalAdmins',
            'totalStudents',
            'totalReports',
            'recentTeachers'
        ));
    }

    /**
     * Teacher dashboard.
     */
    public function teacherDashboard()
    {
        $teacherId = Auth::id();

        $totalStudents  = Student::where('teacher_id', $teacherId)->count();
        $onTrack        = Student::where('teacher_id', $teacherId)->where('status', 'on_track')->count();
        $needSupport    = Student::where('teacher_id', $teacherId)->where('status', 'needs_support')->count();
        $totalReports   = Report::where('teacher_id', $teacherId)->count();

        $recentStudents = Student::where('teacher_id', $teacherId)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('teacher.dashboard', compact(
            'totalStudents',
            'onTrack',
            'needSupport',
            'totalReports',
            'recentStudents'
        ));
    }
}