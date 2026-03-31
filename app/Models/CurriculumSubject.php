<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurriculumSubject extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'kkm' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function curriculumWeightings()
    {
        return $this->hasMany(CurriculumWeighting::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByCurriculum($query, $curriculumId)
    {
        return $query->where('curriculum_id', $curriculumId);
    }

    public function scopeBySubject($query, $subjectId)
    {
        return $query->where('subject_id', $subjectId);
    }

    public function scopeByGradeLevel($query, $gradeLevel)
    {
        return $query->where('grade_level', $gradeLevel);
    }

    public function getGradeLevelLabelAttribute()
    {
        $labels = [
            '1' => 'Kelas 1',
            '2' => 'Kelas 2',
            '3' => 'Kelas 3',
            '4' => 'Kelas 4',
            '5' => 'Kelas 5',
            '6' => 'Kelas 6',
            'X' => 'Kelas X',
            'XI' => 'Kelas XI',
            'XII' => 'Kelas XII',
        ];

        return $labels[$this->grade_level] ?? $this->grade_level;
    }

    public function getDisplayNameAttribute()
    {
        return "{$this->subject->name} - {$this->grade_level_label}";
    }
}
