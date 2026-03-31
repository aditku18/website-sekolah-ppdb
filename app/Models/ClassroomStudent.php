<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassroomStudent extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByClassroom($query, $classroomId)
    {
        return $query->where('classroom_id', $classroomId);
    }

    public function scopeByStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'active' => 'Aktif',
            'moved' => 'Pindah',
            'graduated' => 'Lulus',
            'dropout' => 'Dropout',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function graduate()
    {
        $this->update([
            'status' => 'graduated',
            'end_date' => now(),
        ]);
    }

    public function move($reason = null)
    {
        $this->update([
            'status' => 'moved',
            'end_date' => now(),
            'notes' => $reason,
        ]);
    }
}
