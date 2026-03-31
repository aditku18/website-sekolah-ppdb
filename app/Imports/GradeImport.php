<?php

namespace App\Imports;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GradeImport implements ToModel, WithHeadingRow
{
    private $created = 0;
    private $updated = 0;
    private $skipped = 0;

    public function model(array $row)
    {
        try {
            $nisn = trim($row['nisn'] ?? '');
            $subjectName = trim($row['subject_name'] ?? '');
            $semester = intval($row['semester'] ?? 0);
            $score = floatval($row['score'] ?? 0);
            $description = trim($row['description'] ?? '');

            if (empty($nisn) || empty($subjectName) || empty($semester) || empty($score)) {
                $this->skipped++;
                return null;
            }

            $student = Student::where('nisn', $nisn)->first();
            if (!$student) {
                Log::warning("Grade import: student not found for NISN {$nisn}");
                $this->skipped++;
                return null;
            }

            $subject = Subject::where('name', $subjectName)->first();
            if (!$subject) {
                Log::warning("Grade import: subject not found for name {$subjectName}");
                $this->skipped++;
                return null;
            }

            if ($score < 0 || $score > 100) {
                Log::warning("Grade import: invalid score {$score} for student {$nisn}");
                $this->skipped++;
                return null;
            }

            if (!in_array($semester, [1, 2])) {
                Log::warning("Grade import: invalid semester {$semester} for student {$nisn}");
                $this->skipped++;
                return null;
            }

            $grade = Grade::where('student_id', $student->id)
                          ->where('subject_id', $subject->id)
                          ->where('semester', $semester)
                          ->first();

            if ($grade) {
                $grade->update([
                    'score' => $score,
                    'description' => $description,
                ]);
                $this->updated++;
            } else {
                Grade::create([
                    'student_id' => $student->id,
                    'subject_id' => $subject->id,
                    'semester' => $semester,
                    'score' => $score,
                    'description' => $description,
                ]);
                $this->created++;
            }

            return null;
        } catch (\Throwable $e) {
            Log::error('GradeImport model error', ['error' => $e->getMessage(), 'row' => $row]);
            $this->skipped++;
            return null;
        }
    }

    public function getSummary()
    {
        return "Import selesai. Dibuat: {$this->created}, Diperbarui: {$this->updated}, Dilewati: {$this->skipped}.";
    }
}
