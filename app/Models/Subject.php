<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    // New Assessment System Relationships
    public function curriculumSubjects()
    {
        return $this->hasMany(CurriculumSubject::class);
    }

    public function curriculumWeightings()
    {
        return $this->hasMany(CurriculumWeighting::class);
    }

    public function assessmentSchedules()
    {
        return $this->hasMany(AssessmentSchedule::class);
    }

    public function teacherAssignments()
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    public function gradeCalculations()
    {
        return $this->hasMany(GradeCalculation::class);
    }

    public function reportCardDetails()
    {
        return $this->hasMany(ReportCardDetail::class);
    }

    public function gradeLocks()
    {
        return $this->hasMany(GradeLock::class);
    }
}