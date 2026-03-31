<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curriculum extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function curriculumSubjects()
    {
        return $this->hasMany(CurriculumSubject::class);
    }

    public function curriculumWeightings()
    {
        return $this->hasMany(CurriculumWeighting::class);
    }

    public function gradeConversions()
    {
        return $this->hasMany(GradeConversion::class);
    }

    public function gradeCalculations()
    {
        return $this->hasMany(GradeCalculation::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'curriculum_subjects')
            ->withPivot(['grade_level', 'hours_per_week', 'kkm', 'active'])
            ->wherePivot('active', true);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function getWeightingForSubject($subjectId, $gradeLevel)
    {
        return $this->curriculumWeightings()
            ->where('subject_id', $subjectId)
            ->where('grade_level', $gradeLevel)
            ->where('active', true)
            ->with('assessmentType')
            ->get();
    }

    public function getConversionRules()
    {
        return $this->gradeConversions()
            ->where('active', true)
            ->orderBy('score_min', 'desc')
            ->get();
    }
}
