<?php

namespace App\Http\Controllers;

use App\Models\GradeCalculation;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Student;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function classAnalytics($classroomId)
    {
        $classroom = Classroom::findOrFail($classroomId);
        
        $students = $classroom->activeStudents()
            ->with(['gradeCalculations' => function ($query) {
                $query->with('subject');
            }])
            ->get();

        $analytics = [
            'class_info' => [
                'name' => $classroom->name,
                'grade_level' => $classroom->grade_level,
                'total_students' => $students->count(),
            ],
            'subject_averages' => [],
            'grade_distribution' => [],
            'kkm_achievement' => [],
        ];

        // Calculate subject averages
        $subjectScores = [];
        foreach ($students as $student) {
            foreach ($student->gradeCalculations as $calc) {
                $subjectId = $calc->subject_id;
                if (!isset($subjectScores[$subjectId])) {
                    $subjectScores[$subjectId] = [
                        'subject' => $calc->subject,
                        'scores' => [],
                        'passed' => 0,
                        'total' => 0,
                    ];
                }
                $subjectScores[$subjectId]['scores'][] = $calc->final_score;
                $subjectScores[$subjectId]['total']++;
                if ($calc->passed) {
                    $subjectScores[$subjectId]['passed']++;
                }
            }
        }

        foreach ($subjectScores as $subjectId => $data) {
            $analytics['subject_averages'][] = [
                'subject' => $data['subject'],
                'average' => count($data['scores']) > 0 ? round(array_sum($data['scores']) / count($data['scores']), 2) : 0,
                'pass_rate' => $data['total'] > 0 ? round(($data['passed'] / $data['total']) * 100, 2) : 0,
            ];
        }

        return response()->json($analytics);
    }

    public function studentAnalytics($studentId)
    {
        $student = Student::findOrFail($studentId);
        
        $calculations = $student->gradeCalculations()
            ->with(['subject', 'academicYear'])
            ->get();

        return response()->json([
            'student' => $student,
            'calculations' => $calculations,
            'overall_average' => $calculations->avg('final_score'),
            'subjects_passed' => $calculations->where('passed', true)->count(),
            'total_subjects' => $calculations->count(),
        ]);
    }
}
