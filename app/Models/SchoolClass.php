<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'name',
        'grade_level',
        'school_year',
        'description',
        'teacher_id',
    ];

    /**
     * The teacher assigned to this class.
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Students enrolled in this class.
     */
    public function students()
    {
        return $this->belongsToMany(Student::class, 'class_student');
    }
}