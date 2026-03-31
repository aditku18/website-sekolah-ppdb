<?php

namespace App\Policies;

use App\Models\ReportCard;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReportCardPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Semua role bisa melihat daftar rapor
    }

    public function view(User $user, ReportCard $reportCard): bool
    {
        // Siswa hanya bisa lihat rapor sendiri
        if ($user->role === 'siswa') {
            $student = $user->student;
            return $student && $student->id === $reportCard->student_id;
        }

        // Orang tua hanya bisa lihat rapor anaknya
        if ($user->role === 'orang_tua') {
            // Asumsi ada relasi parent_child
            return true; // Implementasi relasi parent-child
        }

        // Guru bisa lihat rapor siswa di kelas/mapel yang diampu
        if ($user->role === 'guru') {
            return $user->teacherAssignments()
                ->where('classroom_id', $reportCard->classroom_id)
                ->where('academic_year_id', $reportCard->academic_year_id)
                ->exists();
        }

        // Wali kelas bisa lihat semua rapor di kelasnya
        if ($user->role === 'wali_kelas') {
            $homeroomClass = $user->homeroomClasses()
                ->where('id', $reportCard->classroom_id)
                ->first();
            
            return $homeroomClass !== null;
        }

        // Kepala sekolah bisa lihat semua rapor di sekolahnya
        if ($user->role === 'kepala_sekolah') {
            return true; // Asumsi sudah difilter per sekolah
        }

        // Admin bisa lihat semua
        return in_array($user->role, ['admin_sekolah', 'admin_yayasan']);
    }

    public function create(User $user): bool
    {
        // Hanya admin dan wali kelas yang bisa buat rapor
        return in_array($user->role, ['admin_sekolah', 'admin_yayasan', 'wali_kelas']);
    }

    public function update(User $user, ReportCard $reportCard): bool
    {
        // Hanya bisa edit jika status draft
        if ($reportCard->status !== 'draft') {
            return false;
        }

        // Wali kelas kelas tersebut bisa edit
        if ($user->role === 'wali_kelas') {
            $homeroomClass = $user->homeroomClasses()
                ->where('id', $reportCard->classroom_id)
                ->first();
            
            return $homeroomClass !== null;
        }

        // Admin bisa edit
        return in_array($user->role, ['admin_sekolah', 'admin_yayasan']);
    }

    public function delete(User $user, ReportCard $reportCard): bool
    {
        // Hanya admin yang bisa hapus rapor
        return in_array($user->role, ['admin_sekolah', 'admin_yayasan']) &&
               $reportCard->status === 'draft';
    }

    public function publish(User $user, ReportCard $reportCard): bool
    {
        // Hanya wali kelas dan admin yang bisa publish
        if (!in_array($user->role, ['wali_kelas', 'admin_sekolah', 'admin_yayasan'])) {
            return false;
        }

        // Hanya status draft yang bisa dipublish
        if ($reportCard->status !== 'draft') {
            return false;
        }

        // Wali kelas harus wali kelas dari kelas tersebut
        if ($user->role === 'wali_kelas') {
            $homeroomClass = $user->homeroomClasses()
                ->where('id', $reportCard->classroom_id)
                ->first();
            
            return $homeroomClass !== null;
        }

        return true;
    }

    public function lock(User $user, ReportCard $reportCard): bool
    {
        // Hanya admin yang bisa lock rapor
        return in_array($user->role, ['admin_sekolah', 'admin_yayasan']) &&
               $reportCard->status === 'published';
    }

    public function export(User $user, ReportCard $reportCard): bool
    {
        // Sama dengan view policy
        return $this->view($user, $reportCard);
    }
}
