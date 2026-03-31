<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportCard extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'final_average' => 'decimal:2',
        'generated_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function reportCardDetails()
    {
        return $this->hasMany(ReportCardDetail::class);
    }

    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function publishedBy()
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeLocked($query)
    {
        return $query->where('status', 'locked');
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'draft' => 'Draft',
            'published' => 'Published',
            'locked' => 'Locked',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getDisplayPeriodAttribute()
    {
        return "Semester {$this->semester} {$this->academicYear->year}";
    }

    public function canBeEdited()
    {
        return in_array($this->status, ['draft']);
    }

    public function calculateFinalAverage()
    {
        $details = $this->reportCardDetails()->whereNotNull('score')->get();
        
        if ($details->isEmpty()) {
            return null;
        }

        return $details->avg('score');
    }
}
