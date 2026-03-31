<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeConversion extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'score_min' => 'decimal:2',
        'score_max' => 'decimal:2',
        'passing_score' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByCurriculum($query, $curriculumId)
    {
        return $query->where('curriculum_id', $curriculumId);
    }

    public function scopeByPredicate($query, $predicate)
    {
        return $query->where('predicate', $predicate);
    }

    public static function convertScore($score, $curriculumId)
    {
        $conversion = self::where('curriculum_id', $curriculumId)
            ->where('score_min', '<=', $score)
            ->where('score_max', '>=', $score)
            ->where('active', true)
            ->first();

        if (!$conversion) {
            return [
                'predicate' => null,
                'description' => 'Tidak ada konversi',
                'passed' => false,
            ];
        }

        return [
            'predicate' => $conversion->predicate,
            'description' => $conversion->description,
            'passed' => $score >= $conversion->passing_score,
        ];
    }

    public function getRangeDisplayAttribute()
    {
        return "{$this->score_min} - {$this->score_max}";
    }
}
