<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function homeroomTeacher()
    {
        return $this->belongsTo(User::class, 'homeroom_teacher_id');
    }

    public function classroomStudents()
    {
        return $this->hasMany(ClassroomStudent::class);
    }

    public function activeStudents()
    {
        return $this->classroomStudents()->where('status', 'active');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'classroom_students')
            ->withPivot(['status', 'start_date', 'end_date', 'notes'])
            ->wherePivot('status', 'active');
    }

    public function teacherAssignments()
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    public function assessmentSchedules()
    {
        return $this->hasMany(AssessmentSchedule::class);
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

    public function scopeByGradeLevel($query, $gradeLevel)
    {
        return $query->where('grade_level', $gradeLevel);
    }

    public function scopeByAcademicYear($query, $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function getStudentCountAttribute()
    {
        return $this->activeStudents()->count();
    }

    public function getDisplayNameAttribute()
    {
        return "{$this->name} ({$this->grade_level})";
    }
}
