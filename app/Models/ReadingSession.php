<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReadingSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'book_title',
        'pages_read',
        'duration_minutes',
        'comprehension',
        'fluency',
        'notes',
        'session_date',
    ];

    protected $casts = [
        'session_date' => 'date',
    ];

    /**
     * The student this session belongs to.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}