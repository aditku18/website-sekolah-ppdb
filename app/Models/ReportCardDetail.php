<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportCardDetail extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'score' => 'decimal:2',
        'passed' => 'boolean',
    ];

    public function reportCard()
    {
        return $this->belongsTo(ReportCard::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function scopeByComponent($query, $component)
    {
        return $query->where('component_type', $component);
    }

    public function scopeBySubject($query, $subjectId)
    {
        return $query->where('subject_id', $subjectId);
    }

    public function scopeByReportCard($query, $reportCardId)
    {
        return $query->where('report_card_id', $reportCardId);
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

    public function getScoreDisplayAttribute()
    {
        return $this->score ? number_format($this->score, 2) : '-';
    }

    public function getPredicateDisplayAttribute()
    {
        return $this->predicate ?: '-';
    }

    public function getFullDisplayNameAttribute()
    {
        return "{$this->subject->name} - {$this->component_label}";
    }
}
