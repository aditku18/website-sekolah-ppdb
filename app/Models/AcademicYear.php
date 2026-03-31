<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'active' => 'boolean',
    ];

    public function classrooms()
    {
        return $this->hasMany(Classroom::class);
    }

    public function teacherAssignments()
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    public function assessmentSchedules()
    {
        return $this->hasMany(AssessmentSchedule::class);
    }

    public function gradeCalculations()
    {
        return $this->hasMany(GradeCalculation::class);
    }

    public function reportCards()
    {
        return $this->hasMany(ReportCard::class);
    }

    public function gradeLocks()
    {
        return $this->hasMany(GradeLock::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByYear($query, $year)
    {
        return $query->where('year', $year);
    }

    public function scopeBySemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }

    public function getDisplayNameAttribute()
    {
        return "{$this->year} Semester {$this->semester}";
    }
}
