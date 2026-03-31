<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'hadir' => '<span class="badge bg-success">Hadir</span>',
            'sakit' => '<span class="badge bg-warning">Sakit</span>',
            'izin' => '<span class="badge bg-info">Izin</span>',
            'alpha' => '<span class="badge bg-danger">Alpha</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'hadir' => 'success',
            'sakit' => 'warning',
            'izin' => 'info',
            'alpha' => 'danger',
            default => 'secondary',
        };
    }

    public function scopeByDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    public function scopeByClass($query, $class)
    {
        return $query->whereHas('student', function ($q) use ($class) {
            $q->where('class', $class);
        });
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}