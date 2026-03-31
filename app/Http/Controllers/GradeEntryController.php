<?php

namespace App\Http\Controllers;

use App\Models\GradeEntry;
use App\Models\AssessmentSchedule;
use App\Models\Student;
use App\Services\GradeCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GradeEntryController extends Controller
{
    protected $gradeCalculationService;

    public function __construct(GradeCalculationService $gradeCalculationService)
    {
        $this->gradeCalculationService = $gradeCalculationService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Get teacher's assignments
        $assignments = $user->teacherAssignments()
            ->with(['classroom', 'subject', 'academicYear'])
            ->where('active', true)
            ->get();

        $schedules = collect();
        
        if ($request->filled('classroom_id') && $request->filled('subject_id')) {
            $schedules = AssessmentSchedule::where('classroom_id', $request->classroom_id)
                ->where('subject_id', $request->subject_id)
                ->with(['assessmentType', 'gradeEntries' => function ($query) {
                    $query->with('student');
                }])
                ->orderBy('scheduled_date')
                ->get();
        }

        return view('assessment.entries.index', compact('assignments', 'schedules'));
    }

    // ==================== ASSESSMENT SCHEDULES METHODS ====================
    
    public function schedulesIndex(Request $request)
    {
        $query = AssessmentSchedule::with(['classroom', 'subject', 'assessmentType', 'gradeEntries']);
        
        // Filter by classroom
        if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->classroom_id);
        }
        
        // Filter by subject
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        
        // Filter by assessment type
        if ($request->filled('assessment_type_id')) {
            $query->where('assessment_type_id', $request->assessment_type_id);
        }
        
        // Filter by teacher assignments
        if (!in_array(Auth::user()->role, ['admin_sekolah', 'admin_yayasan'])) {
            $userClassroomIds = Auth::user()->teacherAssignments()->pluck('classroom_id');
            $userSubjectIds = Auth::user()->teacherAssignments()->pluck('subject_id');
            
            $query->whereIn('classroom_id', $userClassroomIds)
                  ->whereIn('subject_id', $userSubjectIds);
        }
        
        $schedules = $query->orderBy('scheduled_date', 'desc')->paginate(15);
        
        return view('assessment.schedules.index', compact('schedules'));
    }
    
    public function scheduleCreate()
    {
        $user = Auth::user();
        
        // Get teacher's assignments for dropdown
        $assignments = $user->teacherAssignments()
            ->with(['classroom', 'subject', 'academicYear'])
            ->where('active', true)
            ->get();
            
        // Get assessment types
        $assessmentTypes = \App\Models\AssessmentType::where('active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();
        
        return view('assessment.schedules.create', compact('assignments', 'assessmentTypes'));
    }
    
    public function scheduleStore(Request $request)
    {
        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'subject_id' => 'required|exists:subjects,id',
            'assessment_type_id' => 'required|exists:assessment_types,id',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'max_score' => 'required|numeric|min:1|max:100',
        ]);
        
        // Check if user can access this classroom and subject
        $this->authorizeAssignment($request->classroom_id, $request->subject_id);
        
        try {
            AssessmentSchedule::create([
                'classroom_id' => $request->classroom_id,
                'subject_id' => $request->subject_id,
                'assessment_type_id' => $request->assessment_type_id,
                'title' => $request->title,
                'description' => $request->description,
                'scheduled_date' => $request->scheduled_date,
                'max_score' => $request->max_score,
                'status' => 'scheduled',
                'created_by' => Auth::id(),
            ]);
            
            return redirect()->route('assessment.schedules.index')
                ->with('success', 'Jadwal penilaian berhasil dibuat.');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function scheduleEdit($scheduleId)
    {
        $schedule = AssessmentSchedule::findOrFail($scheduleId);
        
        // Check authorization
        $this->authorizeAssignment($schedule->classroom_id, $schedule->subject_id);
        
        // Don't allow edit if status is completed or cancelled
        if (in_array($schedule->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'Jadwal tidak dapat diedit karena sudah ' . $schedule->status_label);
        }
        
        $assignments = Auth::user()->teacherAssignments()
            ->with(['classroom', 'subject', 'academicYear'])
            ->where('active', true)
            ->get();
            
        $assessmentTypes = \App\Models\AssessmentType::where('active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();
        
        return view('assessment.schedules.edit', compact('schedule', 'assignments', 'assessmentTypes'));
    }
    
    public function scheduleUpdate(Request $request, $scheduleId)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'max_score' => 'required|numeric|min:1|max:100',
            'status' => 'required|in:scheduled,ongoing,completed,cancelled',
        ]);
        
        $schedule = AssessmentSchedule::findOrFail($scheduleId);
        
        // Check authorization
        $this->authorizeAssignment($schedule->classroom_id, $schedule->subject_id);
        
        try {
            $schedule->update([
                'title' => $request->title,
                'description' => $request->description,
                'scheduled_date' => $request->scheduled_date,
                'max_score' => $request->max_score,
                'status' => $request->status,
            ]);
            
            return redirect()->route('assessment.schedules.index')
                ->with('success', 'Jadwal penilaian berhasil diperbarui.');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function scheduleDestroy($scheduleId)
    {
        $schedule = AssessmentSchedule::findOrFail($scheduleId);
        
        // Check authorization
        $this->authorizeAssignment($schedule->classroom_id, $schedule->subject_id);
        
        // Don't allow delete if there are grade entries
        if ($schedule->gradeEntries()->count() > 0) {
            return back()->with('error', 'Jadwal tidak dapat dihapus karena sudah ada nilai yang diinput.');
        }
        
        try {
            $schedule->delete();
            
            return redirect()->route('assessment.schedules.index')
                ->with('success', 'Jadwal penilaian berhasil dihapus.');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    // ==================== APPROVAL METHODS ====================
    
    public function approvalsIndex(Request $request)
    {
        // Only headmaster and admin can access
        if (!in_array(Auth::user()->role, ['kepala_sekolah', 'admin_sekolah', 'admin_yayasan'])) {
            abort(403, 'Unauthorized');
        }
        
        $query = GradeEntry::with([
            'student',
            'assessmentSchedule.classroom',
            'assessmentSchedule.subject',
            'assessmentSchedule.assessmentType',
            'submittedBy',
            'gradeApproval'
        ])->where('status', 'submitted');
        
        // Filter by classroom
        if ($request->filled('classroom_id')) {
            $query->whereHas('assessmentSchedule', function ($q) use ($request) {
                $q->where('classroom_id', $request->classroom_id);
            });
        }
        
        // Filter by subject
        if ($request->filled('subject_id')) {
            $query->whereHas('assessmentSchedule', function ($q) use ($request) {
                $q->where('subject_id', $request->subject_id);
            });
        }
        
        $gradeEntries = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('assessment.approvals.index', compact('gradeEntries'));
    }
    
    // ==================== IMPORT/EXPORT METHODS ====================
    
    public function importForm($scheduleId)
    {
        $schedule = AssessmentSchedule::findOrFail($scheduleId);
        $this->authorizeAccess($schedule);
        
        return view('assessment.entries.import', compact('schedule'));
    }

    public function create($scheduleId)
    {
        $schedule = AssessmentSchedule::with([
            'classroom.activeStudents.student',
            'subject',
            'assessmentType'
        ])->findOrFail($scheduleId);

        // Check if user can access this schedule
        $this->authorizeAccess($schedule);

        $students = $schedule->classroom->activeStudents->map(function ($classroomStudent) {
            return $classroomStudent->student;
        });

        return view('grades.entries.create', compact('schedule', 'students'));
    }

    public function store(Request $request, $scheduleId)
    {
        $request->validate([
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.score' => 'required|numeric|min:0|max:100',
            'grades.*.notes' => 'nullable|string|max:500',
        ]);

        $schedule = AssessmentSchedule::findOrFail($scheduleId);
        $this->authorizeAccess($schedule);

        DB::beginTransaction();
        try {
            foreach ($request->grades as $gradeData) {
                GradeEntry::updateOrCreate(
                    [
                        'student_id' => $gradeData['student_id'],
                        'assessment_schedule_id' => $scheduleId,
                    ],
                    [
                        'score' => $gradeData['score'],
                        'notes' => $gradeData['notes'] ?? null,
                        'status' => 'draft',
                        'submitted_by' => Auth::id(),
                    ]
                );
            }

            DB::commit();
            return redirect()->route('grades.entries.index')
                ->with('success', 'Nilai berhasil disimpan sebagai draft.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($scheduleId)
    {
        $schedule = AssessmentSchedule::with([
            'classroom.activeStudents.student',
            'subject',
            'assessmentType',
            'gradeEntries' => function ($query) {
                $query->with('student');
            }
        ])->findOrFail($scheduleId);

        $this->authorizeAccess($schedule);

        // Create students array with existing grades
        $students = $schedule->classroom->activeStudents->map(function ($classroomStudent) use ($schedule) {
            $student = $classroomStudent->student;
            $gradeEntry = $schedule->gradeEntries->where('student_id', $student->id)->first();
            
            return [
                'student' => $student,
                'grade_entry' => $gradeEntry,
            ];
        });

        return view('grades.entries.edit', compact('schedule', 'students'));
    }

    public function update(Request $request, $scheduleId)
    {
        $request->validate([
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.score' => 'required|numeric|min:0|max:100',
            'grades.*.notes' => 'nullable|string|max:500',
        ]);

        $schedule = AssessmentSchedule::findOrFail($scheduleId);
        $this->authorizeAccess($schedule);

        DB::beginTransaction();
        try {
            foreach ($request->grades as $gradeData) {
                $gradeEntry = GradeEntry::where('student_id', $gradeData['student_id'])
                    ->where('assessment_schedule_id', $scheduleId)
                    ->first();

                if ($gradeEntry) {
                    // Record history if score changed
                    if ($gradeEntry->score != $gradeData['score']) {
                        $gradeEntry->gradeHistories()->create([
                            'old_score' => $gradeEntry->score,
                            'new_score' => $gradeData['score'],
                            'changed_by' => Auth::id(),
                            'ip_address' => $request->ip(),
                            'reason' => $gradeData['reason'] ?? 'Perubahan nilai',
                        ]);
                    }

                    $gradeEntry->update([
                        'score' => $gradeData['score'],
                        'notes' => $gradeData['notes'] ?? null,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('grades.entries.index')
                ->with('success', 'Nilai berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function submit($scheduleId)
    {
        $schedule = AssessmentSchedule::findOrFail($scheduleId);
        $this->authorizeAccess($schedule);

        $gradeEntries = GradeEntry::where('assessment_schedule_id', $scheduleId)
            ->where('status', 'draft')
            ->get();

        if ($gradeEntries->isEmpty()) {
            return back()->with('error', 'Tidak ada nilai draft untuk disubmit.');
        }

        DB::beginTransaction();
        try {
            foreach ($gradeEntries as $entry) {
                $entry->update([
                    'status' => 'submitted',
                    'submitted_at' => now(),
                ]);

                // Create approval record
                $entry->gradeApproval()->create([
                    'status' => 'pending',
                ]);
            }

            DB::commit();
            return redirect()->route('grades.entries.index')
                ->with('success', 'Nilai berhasil disubmit untuk approval.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function approve($gradeEntryId)
    {
        $gradeEntry = GradeEntry::findOrFail($gradeEntryId);
        
        // Check if user can approve (headmaster or admin)
        if (!Auth::user()->role === 'kepala_sekolah' && !Auth::user()->role === 'admin_sekolah') {
            abort(403, 'Unauthorized');
        }

        $gradeEntry->gradeApproval->approve(Auth::id());
        
        // Recalculate grades
        $this->gradeCalculationService->calculateFinalScore(
            $gradeEntry->student_id,
            $gradeEntry->assessmentSchedule->subject_id,
            $gradeEntry->assessmentSchedule->academic_year_id
        );

        return back()->with('success', 'Nilai berhasil disetujui.');
    }

    public function reject(Request $request, $gradeEntryId)
    {
        $request->validate([
            'notes' => 'required|string|max:500',
        ]);

        $gradeEntry = GradeEntry::findOrFail($gradeEntryId);
        
        // Check if user can approve
        if (!Auth::user()->role === 'kepala_sekolah' && !Auth::user()->role === 'admin_sekolah') {
            abort(403, 'Unauthorized');
        }

        $gradeEntry->gradeApproval->reject(Auth::id(), $request->notes);

        return back()->with('success', 'Nilai ditolak dan dikembalikan ke draft.');
    }

    private function authorizeAccess($schedule)
    {
        $user = Auth::user();
        
        if (!$user->canAccessSubject($schedule->subject_id, $schedule->classroom_id)) {
            abort(403, 'Unauthorized');
        }
    }
    
    private function authorizeAssignment($classroomId, $subjectId)
    {
        $user = Auth::user();
        
        // Admin and yayasan can access all
        if (in_array($user->role, ['admin_sekolah', 'admin_yayasan'])) {
            return true;
        }
        
        // Check if user has assignment for this classroom and subject
        if (!$user->canAccessSubject($subjectId, $classroomId)) {
            abort(403, 'Unauthorized');
        }
        
        return true;
    }

    public function import(Request $request, $scheduleId)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        $schedule = AssessmentSchedule::findOrFail($scheduleId);
        $this->authorizeAccess($schedule);

        try {
            $import = new GradeEntryImport($scheduleId);
            Excel::import($import, $request->file('file'));

            return redirect()->route('grades.entries.index')
                ->with('success', 'Data nilai berhasil diimport.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    public function exportTemplate($scheduleId)
    {
        $schedule = AssessmentSchedule::with(['classroom.activeStudents.student'])->findOrFail($scheduleId);
        $this->authorizeAccess($schedule);

        return Excel::download(new GradeEntryTemplateExport($schedule), 'template_nilai.xlsx');
    }
}
