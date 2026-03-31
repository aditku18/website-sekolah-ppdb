<?php

namespace App\Policies;

use App\Models\GradeEntry;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class GradeEntryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isTeacher() || $user->role === 'admin_sekolah' || $user->role === 'admin_yayasan';
    }

    public function view(User $user, GradeEntry $gradeEntry): bool
    {
        // Guru hanya bisa lihat nilai yang diampu
        if ($user->role === 'guru') {
            return $user->canAccessSubject(
                $gradeEntry->assessmentSchedule->subject_id,
                $gradeEntry->assessmentSchedule->classroom_id
            );
        }

        // Wali kelas bisa lihat semua nilai di kelasnya
        if ($user->role === 'wali_kelas') {
            $homeroomClass = $user->homeroomClasses()
                ->where('academic_year_id', $gradeEntry->assessmentSchedule->academic_year_id)
                ->first();
            
            return $homeroomClass && $homeroomClass->id === $gradeEntry->assessmentSchedule->classroom_id;
        }

        // Kepala sekolah bisa lihat semua nilai di sekolahnya
        if ($user->role === 'kepala_sekolah') {
            return true; // Asumsi sudah difilter per sekolah
        }

        // Admin bisa lihat semua
        return in_array($user->role, ['admin_sekolah', 'admin_yayasan']);
    }

    public function create(User $user): bool
    {
        return $user->isTeacher();
    }

    public function update(User $user, GradeEntry $gradeEntry): bool
    {
        // Hanya bisa edit jika status draft atau submitted
        if (!in_array($gradeEntry->status, ['draft', 'submitted'])) {
            return false;
        }

        // Guru yang membuat bisa edit
        if ($user->id === $gradeEntry->submitted_by) {
            return $user->canAccessSubject(
                $gradeEntry->assessmentSchedule->subject_id,
                $gradeEntry->assessmentSchedule->classroom_id
            );
        }

        // Kepala sekolah bisa edit nilai yang sudah disubmit
        if ($user->role === 'kepala_sekolah') {
            return $gradeEntry->status === 'submitted';
        }

        return false;
    }

    public function delete(User $user, GradeEntry $gradeEntry): bool
    {
        // Hanya guru yang membuat dan status draft yang bisa hapus
        if ($gradeEntry->status !== 'draft') {
            return false;
        }

        return $user->id === $gradeEntry->submitted_by &&
               $user->canAccessSubject(
                   $gradeEntry->assessmentSchedule->subject_id,
                   $gradeEntry->assessmentSchedule->classroom_id
               );
    }

    public function submit(User $user, GradeEntry $gradeEntry): bool
    {
        // Hanya guru yang membuat yang bisa submit
        if ($user->id !== $gradeEntry->submitted_by) {
            return false;
        }

        // Hanya status draft yang bisa disubmit
        if ($gradeEntry->status !== 'draft') {
            return false;
        }

        return $user->canAccessSubject(
            $gradeEntry->assessmentSchedule->subject_id,
            $gradeEntry->assessmentSchedule->classroom_id
        );
    }

    public function approve(User $user, GradeEntry $gradeEntry): bool
    {
        // Hanya kepala sekolah dan admin yang bisa approve
        return in_array($user->role, ['kepala_sekolah', 'admin_sekolah', 'admin_yayasan']) &&
               $gradeEntry->status === 'submitted';
    }

    public function reject(User $user, GradeEntry $gradeEntry): bool
    {
        // Sama seperti approve
        return $this->approve($user, $gradeEntry);
    }

    public function lock(User $user, GradeEntry $gradeEntry): bool
    {
        // Hanya admin yang bisa lock
        return in_array($user->role, ['admin_sekolah', 'admin_yayasan']) &&
               $gradeEntry->status === 'approved';
    }
}
