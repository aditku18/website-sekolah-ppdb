<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Import model yang diperlukan
use App\Models\Student;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Attendance;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index()
    {
        // --- Statistik Dasar ---
        $totalStudents = Student::count();
        $totalSubjects = Subject::count();
        $totalGrades = Grade::count();
        $totalAttendances = Attendance::count();

        $recentGrades = Grade::with(['student', 'subject'])
                              ->latest()
                              ->take(5)
                              ->get();

        // --- Data untuk Grafik Distribusi Jenis Kelamin ---
        $genderData = Student::selectRaw('gender, COUNT(*) as count')
                             ->groupBy('gender')
                             ->pluck('count', 'gender');

        // --- Data Absensi Hari Ini ---
        $today = now()->format('Y-m-d');
        $todayAttendances = Attendance::whereDate('date', $today)->get();
        
        $attendanceStats = [
            'total_today' => $todayAttendances->count(),
            'hadir_today' => $todayAttendances->where('status', 'hadir')->count(),
            'sakit_today' => $todayAttendances->where('status', 'sakit')->count(),
            'izin_today' => $todayAttendances->where('status', 'izin')->count(),
            'alpha_today' => $todayAttendances->where('status', 'alpha')->count(),
        ];

        // --- Aktivitas Absensi Terbaru ---
        $recentAttendances = Attendance::with('student')
                                       ->latest()
                                       ->take(5)
                                       ->get();

        // Kirim SEMUA variabel ke view
        return view('dashboard', compact(
            'totalStudents',
            'totalSubjects',
            'totalGrades',
            'totalAttendances',
            'recentGrades',
            'genderData',
            'attendanceStats',
            'recentAttendances'
        ));
    }
}