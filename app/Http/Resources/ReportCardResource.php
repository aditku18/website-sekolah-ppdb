<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student' => [
                'id' => $this->student->id,
                'name' => $this->student->name,
                'nisn' => $this->student->nisn ?? null,
                'classroom' => $this->classroom->name,
                'grade_level' => $this->classroom->grade_level,
            ],
            'academic_year' => [
                'id' => $this->academic_year_id,
                'year' => $this->academicYear->year,
                'semester' => $this->academicYear->semester,
                'display_name' => $this->academicYear->display_name,
            ],
            'classroom' => [
                'id' => $this->classroom->id,
                'name' => $this->classroom->name,
                'grade_level' => $this->classroom->grade_level,
            ],
            'semester' => $this->semester,
            'final_average' => $this->final_average ? (float) number_format($this->final_average, 2) : null,
            'final_predicate' => $this->final_predicate,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'display_period' => $this->display_period,
            'details' => ReportCardDetailResource::collection($this->whenLoaded('reportCardDetails')),
            'generated_by' => $this->generatedBy ? [
                'id' => $this->generatedBy->id,
                'name' => $this->generatedBy->name,
            ] : null,
            'generated_at' => $this->generated_at,
            'published_by' => $this->publishedBy ? [
                'id' => $this->publishedBy->id,
                'name' => $this->publishedBy->name,
            ] : null,
            'published_at' => $this->published_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
