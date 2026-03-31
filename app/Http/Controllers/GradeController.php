<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $grades = Grade::with('student', 'subject')
                    ->when($search, function ($query, $search) {
                        return $query->whereHas('student', function ($q) use ($search) {
                            $q->where('name', 'like', '%' . $search . '%')
                              ->orWhere('nisn', 'like', '%' . $search . '%');
                        })->orWhereHas('subject', function ($q) use ($search) {
                            $q->where('name', 'like', '%' . $search . '%');
                        });
                    })
                    ->latest()
                    ->paginate(10);

        return view('grades.index', compact('grades'));
    }

    public function create()
    {
        $students = Student::all();
        $subjects = Subject::all();
        return view('grades.create', compact('students', 'subjects'));
    }

    public function store(Request $request)
    {
        // Handle both bulk input (scores array) and single input (student_id + score)
        if ($request->has('scores')) {
            // Bulk input from create view
            $request->validate([
                'subject_id' => 'required|exists:subjects,id',
                'semester' => 'required|in:1,2',
                'grade_type' => 'required|in:Ulangan Harian,Tugas,Praktik,PTS,UTS/US',
                'scores' => 'required|array',
                'scores.*' => 'nullable|numeric|min:0|max:100',
            ]);

            $subjectId = $request->input('subject_id');
            $semester = $request->input('semester');
            $gradeType = $request->input('grade_type');
            $scores = $request->input('scores');

            $created = 0;
            $updated = 0;

            foreach ($scores as $studentId => $score) {
                if (empty($score)) continue;

                $grade = Grade::where('student_id', $studentId)
                             ->where('subject_id', $subjectId)
                             ->where('semester', $semester)
                             ->where('grade_type', $gradeType)
                             ->first();

                if ($grade) {
                    $grade->update(['score' => $score]);
                    $updated++;
                } else {
                    Grade::create([
                        'student_id' => $studentId,
                        'subject_id' => $subjectId,
                        'semester' => $semester,
                        'grade_type' => $gradeType,
                        'score' => $score,
                    ]);
                    $created++;
                }
            }

            $message = "Nilai berhasil disimpan. Dibuat: {$created}, Diperbarui: {$updated}.";
            return redirect()->route('grades.index')->with('success', $message);
        } else {
            // Single input (legacy/direct form)
            $request->validate([
                'student_id' => 'required|exists:students,id',
                'subject_id' => 'required|exists:subjects,id',
                'semester' => 'required|in:1,2',
                'grade_type' => 'required|in:Ulangan Harian,Tugas,Praktik,PTS,UTS/US',
                'score' => 'required|numeric|min:0|max:100',
                'description' => 'nullable|string|max:255',
            ]);

            Grade::create($request->all());
            return redirect()->route('grades.index')->with('success', 'Data nilai berhasil ditambahkan.');
        }
    }

    public function show(Grade $grade)
    {
        return view('grades.show', compact('grade'));
    }

    public function edit(Grade $grade)
    {
        $students = Student::all();
        $subjects = Subject::all();
        return view('grades.edit', compact('grade', 'students', 'subjects'));
    }

    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'semester' => 'required|in:1,2',
            'grade_type' => 'required|in:Ulangan Harian,Tugas,Praktik,PTS,UTS/US',
            'score' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string|max:255',
        ]);

        $grade->update($request->all());
        return redirect()->route('grades.index')->with('success', 'Data nilai berhasil diperbarui.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('success', 'Data nilai berhasil dihapus.');
    }

    /**
     * Show form for bulk input by class
     */
    public function inputByClass()
    {
        $classes = Student::select('class')->distinct()->get()->pluck('class');
        $subjects = Subject::all();
        $gradeTypes = ['Ulangan Harian', 'Tugas', 'Praktik', 'PTS', 'UTS/US'];
        return view('grades.input-by-class', compact('classes', 'subjects', 'gradeTypes'));
    }

    /**
     * Get students by class (AJAX)
     */
    public function getStudentsByClass($class)
    {
        $students = Student::where('class', $class)->get(['id', 'nisn', 'name']);
        return response()->json($students);
    }

    /**
     * Store bulk grades by class
     */
    public function storeByClass(Request $request)
    {
        $request->validate([
            'class' => 'required|string',
            'subject_id' => 'required|exists:subjects,id',
            'semester' => 'required|in:1,2',
            'grade_type' => 'required|in:Ulangan Harian,Tugas,Praktik,PTS,UTS/US',
            'scores' => 'required|array',
            'scores.*' => 'nullable|numeric|min:0|max:100',
        ]);

        $class = $request->input('class');
        $subjectId = $request->input('subject_id');
        $semester = $request->input('semester');
        $gradeType = $request->input('grade_type');
        $scores = $request->input('scores');

        $created = 0;
        $updated = 0;

        foreach ($scores as $studentId => $score) {
            if (empty($score)) continue;

            $grade = Grade::where('student_id', $studentId)
                         ->where('subject_id', $subjectId)
                         ->where('semester', $semester)
                         ->where('grade_type', $gradeType)
                         ->first();

            if ($grade) {
                $grade->update(['score' => $score]);
                $updated++;
            } else {
                Grade::create([
                    'student_id' => $studentId,
                    'subject_id' => $subjectId,
                    'semester' => $semester,
                    'grade_type' => $gradeType,
                    'score' => $score,
                ]);
                $created++;
            }
        }

        $message = "Nilai berhasil disimpan. Dibuat: {$created}, Diperbarui: {$updated}.";
        return redirect()->route('grades.index')->with('success', $message);
    }

    /**
     * Import grades from CSV/XLSX file
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xls,xlsx',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());

        Log::info('Grade import requested', [
            'originalName' => $file->getClientOriginalName(),
            'extension' => $ext,
            'size' => $file->getSize(),
            'mime' => $file->getMimeType(),
            'isValid' => $file->isValid(),
        ]);

        $rows = [];

        // For CSV/TXT, use direct parsing
        if (in_array($ext, ['csv', 'txt'])) {
            $handle = fopen($file->getRealPath(), 'r');
            if ($handle === false) {
                Log::error('Grade import failed to open CSV file');
                return redirect()->route('grades.index')->with('error', 'Gagal membuka file.');
            }
            while (($data = fgetcsv($handle)) !== false) {
                $rows[] = $data;
            }
            fclose($handle);
            Log::info('Grade import parsed csv', ['rows' => count($rows), 'preview' => array_slice($rows, 0, 5)]);
        } 
        // If maatwebsite/excel is available for XLSX, use it
        elseif (class_exists(\Maatwebsite\Excel\Excel::class)) {
            try {
                Log::info('Grade import using maatwebsite/excel for XLSX');
                $import = new \App\Imports\GradeImport();
                \Maatwebsite\Excel\Facades\Excel::import($import, $file);
                return redirect()->route('grades.index')->with('success', $import->getSummary());
            } catch (\Throwable $e) {
                Log::error('Grade import failed (excel)', ['error' => $e->getMessage()]);
                return redirect()->route('grades.index')->with('error', 'Gagal mengimpor file: ' . $e->getMessage());
            }
        } 
        else {
            return redirect()->route('grades.index')->with('error', 'Format file tidak didukung. Untuk XLSX tanpa paket excel, gunakan CSV. Atau instal paket "maatwebsite/excel".');
        }

        if (count($rows) === 0) {
            return redirect()->route('grades.index')->with('error', 'File kosong atau format tidak dikenali.');
        }

        // normalize header and strip BOM on first column if present
        $rawHeader = $rows[0];
        if (isset($rawHeader[0])) {
            $rawHeader[0] = preg_replace('/\xEF\xBB\xBF/', '', $rawHeader[0]);
        }
        $header = array_map('trim', array_map('strtolower', $rawHeader));
        $expected = ['nisn', 'subject_name', 'semester', 'score', 'description'];
        $missing = array_diff($expected, $header);
        if (!empty($missing)) {
            $msg = 'Header tidak sesuai. Kolom yang hilang: ' . implode(', ', $missing) . '. Gunakan template yang disediakan.';
            Log::warning('Grade import header mismatch', ['header' => $header, 'missing' => $missing]);
            return redirect()->route('grades.index')->with('error', $msg);
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            // normalize row to associative using header keys
            $data = [];
            foreach ($header as $idx => $key) {
                $data[$key] = isset($row[$idx]) ? trim($row[$idx]) : '';
            }

            $nisn = $data['nisn'] ?? '';
            $subjectName = $data['subject_name'] ?? '';
            $semester = $data['semester'] ?? '';
            $score = $data['score'] ?? '';
            $description = $data['description'] ?? '';

            if (empty($nisn) || empty($subjectName) || empty($semester) || empty($score)) {
                $skipped++;
                continue;
            }

            // Find student by NISN
            $student = Student::where('nisn', $nisn)->first();
            if (!$student) {
                Log::warning("Grade import: student not found for NISN {$nisn}");
                $skipped++;
                continue;
            }

            // Find subject by name
            $subject = Subject::where('name', $subjectName)->first();
            if (!$subject) {
                Log::warning("Grade import: subject not found for name {$subjectName}");
                $skipped++;
                continue;
            }

            $score = floatval($score);
            if ($score < 0 || $score > 100) {
                Log::warning("Grade import: invalid score {$score} for student {$nisn}");
                $skipped++;
                continue;
            }

            $semester = intval($semester);
            if (!in_array($semester, [1, 2])) {
                Log::warning("Grade import: invalid semester {$semester} for student {$nisn}");
                $skipped++;
                continue;
            }

            // Check if grade already exists (unique by student_id, subject_id, semester)
            $grade = Grade::where('student_id', $student->id)
                          ->where('subject_id', $subject->id)
                          ->where('semester', $semester)
                          ->first();

            if ($grade) {
                $grade->update([
                    'score' => $score,
                    'description' => $description,
                ]);
                $updated++;
            } else {
                Grade::create([
                    'student_id' => $student->id,
                    'subject_id' => $subject->id,
                    'semester' => $semester,
                    'score' => $score,
                    'description' => $description,
                ]);
                $created++;
            }
        }

        $message = "Import selesai. Dibuat: {$created}, Diperbarui: {$updated}, Dilewati: {$skipped}.";
        Log::info('Grade import finished', ['created' => $created, 'updated' => $updated, 'skipped' => $skipped]);
        return redirect()->route('grades.index')->with('success', $message);
    }

    /**
     * Export grades to CSV
     */
    public function export()
    {
        $grades = Grade::with('student', 'subject')->get();

        $filename = 'grades_' . date('YmdHis') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $handle = fopen('php://memory', 'w');
        fputcsv($handle, ['NISN', 'Nama Siswa', 'Mata Pelajaran', 'Semester', 'Nilai', 'Keterangan']);

        foreach ($grades as $grade) {
            fputcsv($handle, [
                $grade->student->nisn,
                $grade->student->name,
                $grade->subject->name,
                $grade->semester,
                $grade->score,
                $grade->description,
            ]);
        }

        rewind($handle);
        $content = stream_get_clean();

        Log::info('Grade export', ['count' => $grades->count()]);

        return response($content, 200, $headers);
    }
}
