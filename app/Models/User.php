<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'nip',
        'nuptk',
        'active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'active' => 'boolean',
    ];

    // Relationships for Assessment System
    public function teacherAssignments()
    {
        return $this->hasMany(TeacherAssignment::class, 'teacher_id');
    }

    public function homeroomClasses()
    {
        return $this->hasMany(Classroom::class, 'homeroom_teacher_id');
    }

    public function gradeEntries()
    {
        return $this->hasMany(GradeEntry::class, 'submitted_by');
    }

    public function approvedGrades()
    {
        return $this->hasMany(GradeEntry::class, 'approved_by');
    }

    public function gradeHistories()
    {
        return $this->hasMany(GradeHistory::class, 'changed_by');
    }

    public function reportCards()
    {
        return $this->hasMany(ReportCard::class, 'generated_by');
    }

    public function publishedReportCards()
    {
        return $this->hasMany(ReportCard::class, 'published_by');
    }

    // Check if user is teacher
    public function isTeacher()
    {
        return in_array($this->role, ['guru', 'kepala_sekolah', 'wali_kelas']);
    }

    // Check if user can access specific subject
    public function canAccessSubject($subjectId, $classroomId = null)
    {
        return $this->teacherAssignments()
            ->where('subject_id', $subjectId)
            ->when($classroomId, function ($query, $classroomId) {
                return $query->where('classroom_id', $classroomId);
            })
            ->where('active', true)
            ->exists();
    }
}
