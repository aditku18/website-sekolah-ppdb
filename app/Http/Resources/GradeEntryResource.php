<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GradeEntryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student' => [
                'id' => $this->student->id,
                'name' => $this->student->name,
                'nisn' => $this->student->nisn ?? null,
            ],
            'assessment_schedule' => [
                'id' => $this->assessment_schedule_id,
                'title' => $this->assessmentSchedule->title,
                'assessment_type' => [
                    'id' => $this->assessmentSchedule->assessmentType->id,
                    'name' => $this->assessmentSchedule->assessmentType->name,
                    'category' => $this->assessmentSchedule->assessmentType->category,
                    'category_label' => $this->assessmentSchedule->assessmentType->category_label,
                ],
                'subject' => [
                    'id' => $this->assessmentSchedule->subject->id,
                    'name' => $this->assessmentSchedule->subject->name,
                    'code' => $this->assessmentSchedule->subject->code ?? null,
                ],
                'classroom' => [
                    'id' => $this->assessmentSchedule->classroom->id,
                    'name' => $this->assessmentSchedule->classroom->name,
                    'grade_level' => $this->assessmentSchedule->classroom->grade_level,
                ],
                'scheduled_date' => $this->assessmentSchedule->scheduled_date,
                'max_score' => $this->assessmentSchedule->max_score,
            ],
            'score' => (float) number_format($this->score, 2),
            'notes' => $this->notes,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'submitted_by' => $this->submittedBy ? [
                'id' => $this->submittedBy->id,
                'name' => $this->submittedBy->name,
            ] : null,
            'submitted_at' => $this->submitted_at,
            'approved_by' => $this->approvedBy ? [
                'id' => $this->approvedBy->id,
                'name' => $this->approvedBy->name,
            ] : null,
            'approved_at' => $this->approved_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
