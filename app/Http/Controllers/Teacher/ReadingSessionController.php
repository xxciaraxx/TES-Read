<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ReadingSession;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReadingSessionController extends Controller
{
    /**
     * Display a listing of reading sessions.
     */
    public function index()
    {
        $sessions = ReadingSession::whereHas('student', function ($q) {
                $q->where('teacher_id', Auth::id());
            })
            ->with('student')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('teacher.reading-sessions.index', compact('sessions'));
    }

    /**
     * Show the form for creating a new reading session.
     */
    public function create()
    {
        $students = Student::where('teacher_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('teacher.reading-sessions.create', compact('students'));
    }

    /**
     * Store a newly created reading session.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'       => 'required|exists:students,id',
            'book_title'       => 'required|string|max:255',
            'pages_read'       => 'required|integer|min:1',
            'duration_minutes' => 'required|integer|min:1',
            'comprehension'    => 'required|integer|min:1|max:10',
            'fluency'          => 'required|integer|min:1|max:10',
            'notes'            => 'nullable|string|max:1000',
            'session_date'     => 'required|date',
        ]);

        // Ensure the student belongs to this teacher
        $student = Student::findOrFail($validated['student_id']);
        if ($student->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        ReadingSession::create($validated);

        return redirect()->route('teacher.reading-sessions')
            ->with('success', 'Reading session recorded successfully!');
    }

    /**
     * Display the specified reading session.
     */
    public function show(ReadingSession $session)
    {
        $this->authorizeSession($session);

        $session->load('student');

        return view('teacher.reading-sessions.show', compact('session'));
    }

    /**
     * Remove the specified reading session.
     */
    public function destroy(ReadingSession $session)
    {
        $this->authorizeSession($session);

        $session->delete();

        return redirect()->route('teacher.reading-sessions')
            ->with('success', 'Reading session deleted.');
    }

    /**
     * Ensure the authenticated teacher owns this session's student.
     */
    private function authorizeSession(ReadingSession $session)
    {
        if ($session->student->teacher_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}