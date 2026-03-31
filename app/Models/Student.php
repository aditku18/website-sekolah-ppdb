<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    // New Assessment System Relationships
    public function gradeEntries()
    {
        return $this->hasMany(GradeEntry::class);
    }

    public function gradeCalculations()
    {
        return $this->hasMany(GradeCalculation::class);
    }

    public function reportCards()
    {
        return $this->hasMany(ReportCard::class);
    }

    public function classroomStudents()
    {
        return $this->hasMany(ClassroomStudent::class);
    }

    public function currentClassroom($academicYearId = null)
    {
        return $this->classroomStudents()
            ->with('classroom')
            ->when($academicYearId, function ($query, $academicYearId) {
                return $query->whereHas('classroom', function ($q) use ($academicYearId) {
                    $q->where('academic_year_id', $academicYearId);
                });
            })
            ->where('status', 'active')
            ->first();
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function getAttendanceStatistics($startDate = null, $endDate = null)
    {
        $query = $this->attendances();
        
        if ($startDate && $endDate) {
            $query->whereBetween('date', [$startDate, $endDate]);
        }

        $attendances = $query->get();
        
        return [
            'total' => $attendances->count(),
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'izin' => $attendances->where('status', 'izin')->count(),
            'alpha' => $attendances->where('status', 'alpha')->count(),
        ];
    }

    public function getAttendancePercentage($startDate = null, $endDate = null)
    {
        $stats = $this->getAttendanceStatistics($startDate, $endDate);
        
        if ($stats['total'] === 0) {
            return 0;
        }
        
        return round(($stats['hadir'] / $stats['total']) * 100, 2);
    }

    public function scopeByClass($query, $class)
    {
        return $query->where('class', $class);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('nisn', 'like', "%{$search}%");
        });
    }
}