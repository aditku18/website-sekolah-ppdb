<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssessmentType extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'is_formative' => 'boolean',
        'active' => 'boolean',
    ];

    public function curriculumWeightings()
    {
        return $this->hasMany(CurriculumWeighting::class);
    }

    public function assessmentSchedules()
    {
        return $this->hasMany(AssessmentSchedule::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeFormative($query)
    {
        return $query->where('is_formative', true);
    }

    public function scopeSummative($query)
    {
        return $query->where('is_formative', false);
    }

    public function getCategoryLabelAttribute()
    {
        $labels = [
            'pengetahuan' => 'Pengetahuan',
            'keterampilan' => 'Keterampilan',
            'sikap' => 'Sikap/Karakter',
            'projek' => 'Projek/P5',
        ];

        return $labels[$this->category] ?? $this->category;
    }

    public function getTypeLabelAttribute()
    {
        return $this->is_formative ? 'Formatif' : 'Sumatif';
    }
}
