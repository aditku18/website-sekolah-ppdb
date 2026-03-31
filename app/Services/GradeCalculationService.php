<?php

namespace App\Services;

use App\Models\GradeEntry;
use App\Models\GradeCalculation;
use App\Models\CurriculumWeighting;
use App\Models\Curriculum;
use App\Models\GradeConversion;
use Illuminate\Support\Facades\DB;

class GradeCalculationService
{
    public function calculateFinalScore($studentId, $subjectId, $academicYearId, $componentType = null)
    {
        // Get curriculum for this subject and academic year
        $curriculum = $this->getCurriculumForSubject($subjectId, $academicYearId);
        
        if (!$curriculum) {
            return null;
        }

        // Get all grade entries for this student
        $gradeEntries = GradeEntry::whereHas('assessmentSchedule', function ($query) use ($subjectId, $academicYearId, $componentType) {
            $query->where('subject_id', $subjectId)
                  ->where('academic_year_id', $academicYearId)
                  ->when($componentType, function ($q) use ($componentType) {
                      return $q->whereHas('assessmentType', function ($subQ) use ($componentType) {
                          $subQ->where('category', $componentType);
                      });
                  });
        })
        ->where('student_id', $studentId)
        ->where('status', 'approved')
        ->with('assessmentSchedule.assessmentType')
        ->get();

        if ($gradeEntries->isEmpty()) {
            return null;
        }

        // Group by component type
        $componentScores = [];
        foreach ($gradeEntries as $entry) {
            $componentType = $entry->assessmentSchedule->assessmentType->category;
            $assessmentTypeId = $entry->assessmentSchedule->assessment_type_id;
            
            if (!isset($componentScores[$componentType])) {
                $componentScores[$componentType] = [
                    'entries' => [],
                    'total_weighted' => 0,
                    'total_weight' => 0
                ];
            }
            
            $componentScores[$componentType]['entries'][] = $entry;
        }

        // Calculate weighted scores for each component
        $results = [];
        foreach ($componentScores as $componentType => $data) {
            $result = $this->calculateComponentScore(
                $studentId, 
                $subjectId, 
                $academicYearId, 
                $curriculum->id, 
                $componentType, 
                $data['entries']
            );
            
            if ($result) {
                $results[] = $result;
            }
        }

        return $results;
    }

    private function calculateComponentScore($studentId, $subjectId, $academicYearId, $curriculumId, $componentType, $entries)
    {
        // Get student's grade level
        $student = \App\Models\Student::find($studentId);
        $classroomStudent = $student->currentClassroom($academicYearId);
        
        if (!$classroomStudent) {
            return null;
        }

        $gradeLevel = $classroomStudent->classroom->grade_level;

        // Get weighting rules for this component
        $weightings = CurriculumWeighting::where('curriculum_id', $curriculumId)
            ->where('subject_id', $subjectId)
            ->where('grade_level', $gradeLevel)
            ->whereHas('assessmentType', function ($query) use ($componentType) {
                $query->where('category', $componentType);
            })
            ->where('active', true)
            ->get();

        if ($weightings->isEmpty()) {
            return null;
        }

        // Calculate weighted scores
        $totalWeightedScore = 0;
        $totalWeight = 0;
        $rawScores = [];

        foreach ($entries as $entry) {
            $assessmentTypeId = $entry->assessmentSchedule->assessment_type_id;
            $weighting = $weightings->where('assessment_type_id', $assessmentTypeId)->first();
            
            if ($weighting) {
                $weightedScore = ($entry->score * $weighting->weight) / 100;
                $totalWeightedScore += $weightedScore;
                $totalWeight += $weighting->weight;
                $rawScores[] = $entry->score;
            }
        }

        if ($totalWeight == 0) {
            return null;
        }

        // Calculate scores
        $rawScore = count($rawScores) > 0 ? array_sum($rawScores) / count($rawScores) : 0;
        $weightedScore = $totalWeightedScore;
        $finalScore = ($totalWeightedScore / $totalWeight) * 100;

        // Get conversion
        $conversion = GradeConversion::convertScore($finalScore, $curriculumId);

        // Save or update grade calculation
        return GradeCalculation::updateOrCreate(
            [
                'student_id' => $studentId,
                'subject_id' => $subjectId,
                'academic_year_id' => $academicYearId,
                'component_type' => $componentType,
            ],
            [
                'curriculum_id' => $curriculumId,
                'raw_score' => $rawScore,
                'weighted_score' => $weightedScore,
                'final_score' => $finalScore,
                'predicate' => $conversion['predicate'],
                'description' => $conversion['description'],
                'passed' => $conversion['passed'],
                'calculated_at' => now(),
            ]
        );
    }

    private function getCurriculumForSubject($subjectId, $academicYearId)
    {
        // Get active curriculum for this academic year
        // This is a simplified logic - you might want to make this more sophisticated
        return Curriculum::where('active', true)->first();
    }

    public function recalculateAllForStudent($studentId, $academicYearId)
    {
        $student = \App\Models\Student::find($studentId);
        $classroomStudent = $student->currentClassroom($academicYearId);
        
        if (!$classroomStudent) {
            return [];
        }

        // Get all subjects for this classroom
        $subjects = \App\Models\TeacherAssignment::where('classroom_id', $classroomStudent->classroom_id)
            ->where('academic_year_id', $academicYearId)
            ->with('subject')
            ->get()
            ->pluck('subject');

        $results = [];
        foreach ($subjects as $subject) {
            $result = $this->calculateFinalScore($studentId, $subject->id, $academicYearId);
            if ($result) {
                $results = array_merge($results, $result);
            }
        }

        return $results;
    }

    public function getClassRanking($classroomId, $subjectId = null)
    {
        $query = GradeCalculation::whereHas('student', function ($q) use ($classroomId) {
            $q->whereHas('classroomStudents', function ($subQ) use ($classroomId) {
                $subQ->where('classroom_id', $classroomId)->where('status', 'active');
            });
        });

        if ($subjectId) {
            $query->where('subject_id', $subjectId);
        }

        $calculations = $query->with('student')->get();

        // Group by student and calculate averages
        $studentScores = [];
        foreach ($calculations as $calc) {
            $studentId = $calc->student_id;
            if (!isset($studentScores[$studentId])) {
                $studentScores[$studentId] = [
                    'student' => $calc->student,
                    'scores' => [],
                    'average' => 0,
                ];
            }
            $studentScores[$studentId]['scores'][] = $calc->final_score;
        }

        // Calculate averages and sort
        foreach ($studentScores as $studentId => &$data) {
            $data['average'] = count($data['scores']) > 0 ? array_sum($data['scores']) / count($data['scores']) : 0;
        }

        uasort($studentScores, function ($a, $b) {
            return $b['average'] <=> $a['average'];
        });

        return array_values($studentScores);
    }
}
