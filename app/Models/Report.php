<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'student_id',
        'title',
        'period',
        'summary',
        'strengths',
        'areas',
        'goals',
    ];

    /**
     * The teacher who created this report.
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * The student this report is about.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}