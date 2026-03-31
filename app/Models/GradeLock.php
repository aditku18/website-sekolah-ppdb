<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeLock extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'locked' => 'boolean',
        'locked_at' => 'datetime',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function lockedBy()
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    public function scopeLocked($query)
    {
        return $query->where('locked', true);
    }

    public function scopeUnlocked($query)
    {
        return $query->where('locked', false);
    }

    public function scopeByComponent($query, $component)
    {
        return $query->where('component_type', $component);
    }

    public function scopeByClassroom($query, $classroomId)
    {
        return $query->where('classroom_id', $classroomId);
    }

    public function scopeBySubject($query, $subjectId)
    {
        return $query->where('subject_id', $subjectId);
    }

    public function lock($userId, $reason = null)
    {
        $this->update([
            'locked' => true,
            'locked_by' => $userId,
            'locked_at' => now(),
            'reason' => $reason,
        ]);
    }

    public function unlock($userId)
    {
        $this->update([
            'locked' => false,
            'locked_by' => $userId,
            'locked_at' => now(),
            'reason' => 'Dibuka kembali oleh ' . User::find($userId)->name,
        ]);
    }

    public function getStatusLabelAttribute()
    {
        return $this->locked ? 'Dikunci' : 'Terbuka';
    }

    public static function isLocked($classroomId, $subjectId, $academicYearId, $semester, $componentType = null)
    {
        return self::where('classroom_id', $classroomId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->when($componentType, function ($query, $componentType) {
                return $query->where('component_type', $componentType);
            })
            ->where('locked', true)
            ->exists();
    }
}
