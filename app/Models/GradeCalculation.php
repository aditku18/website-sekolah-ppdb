<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeCalculation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'raw_score' => 'decimal:2',
        'weighted_score' => 'decimal:2',
        'final_score' => 'decimal:2',
        'passed' => 'boolean',
        'calculated_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class);
    }

    public function scopeByComponent($query, $component)
    {
        return $query->where('component_type', $component);
    }

    public function scopeByStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeBySubject($query, $subjectId)
    {
        return $query->where('subject_id', $subjectId);
    }

    public function scopeByAcademicYear($query, $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function getComponentLabelAttribute()
    {
        $labels = [
            'pengetahuan' => 'Pengetahuan',
            'keterampilan' => 'Keterampilan',
            'sikap' => 'Sikap/Karakter',
            'projek' => 'Projek/P5',
        ];

        return $labels[$this->component_type] ?? $this->component_type;
    }

    public function getPassedLabelAttribute()
    {
        return $this->passed ? 'Lulus' : 'Tidak Lulus';
    }
}
