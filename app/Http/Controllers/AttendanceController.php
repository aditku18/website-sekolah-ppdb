<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        // Debug: Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu');
        }

        $date = $request->date ?? Carbon::today()->format('Y-m-d');
        $class = $request->class;
        $search = $request->search;

        $attendances = Attendance::with('student')
            ->when($date, function ($query, $date) {
                return $query->whereDate('date', $date);
            })
            ->when($class, function ($query, $class) {
                return $query->whereHas('student', function ($q) use ($class) {
                    $q->where('class', $class);
                });
            })
            ->when($search, function ($query, $search) {
                return $query->whereHas('student', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nisn', 'like', "%{$search}%");
                });
            })
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $classes = Student::distinct()->pluck('class')->filter();
        $statistics = $this->getStatistics($date, $class);

        return view('attendances.index', compact('attendances', 'classes', 'statistics'));
    }

    public function create()
    {
        $students = Student::orderBy('class')->orderBy('name')->get();
        $date = request('date') ?? Carbon::today()->format('Y-m-d');
        
        return view('attendances.create', compact('students', 'date'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => 'required|in:hadir,sakit,izin,alpha',
            'attendances.*.notes' => 'nullable|string|max:255'
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->attendances as $attendance) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $attendance['student_id'],
                        'date' => $request->date
                    ],
                    [
                        'status' => $attendance['status'],
                        'notes' => $attendance['notes'] ?? null
                    ]
                );
            }
        });

        return redirect()
            ->route('attendances.index', ['date' => $request->date])
            ->with('success', 'Data absensi berhasil disimpan!');
    }

    public function show(Attendance $attendance)
    {
        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        return view('attendances.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'status' => 'required|in:hadir,sakit,izin,alpha',
            'notes' => 'nullable|string|max:255'
        ]);

        $attendance->update($request->all());

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Data absensi berhasil diperbarui!');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Data absensi berhasil dihapus!');
    }

    public function report(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::today()->format('Y-m-d');
        $class = $request->class;

        $students = Student::when($class, function ($query, $class) {
                return $query->where('class', $class);
            })
            ->with(['attendances' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate]);
            }])
            ->orderBy('class')
            ->orderBy('name')
            ->get();

        $classes = Student::distinct()->pluck('class')->filter();

        return view('attendances.report', compact('students', 'classes', 'startDate', 'endDate'));
    }

    public function bulkCreate()
    {
        $classes = Student::distinct()->pluck('class')->filter();
        $date = request('date') ?? Carbon::today()->format('Y-m-d');
        
        return view('attendances.bulk-create', compact('classes', 'date'));
    }

    public function getStudentsByClass($class)
    {
        $students = Student::where('class', $class)
            ->orderBy('name')
            ->get(['id', 'name', 'nis']);

        return response()->json($students);
    }

    private function getStatistics($date = null, $class = null)
    {
        $query = Attendance::when($date, function ($query, $date) {
                return $query->whereDate('date', $date);
            })
            ->when($class, function ($query, $class) {
                return $query->whereHas('student', function ($q) use ($class) {
                    $q->where('class', $class);
                });
            });

        $total = $query->count();
        
        return [
            'total' => $total,
            'hadir' => $query->where('status', 'hadir')->count(),
            'sakit' => $query->where('status', 'sakit')->count(),
            'izin' => $query->where('status', 'izin')->count(),
            'alpha' => $query->where('status', 'alpha')->count(),
        ];
    }
}
