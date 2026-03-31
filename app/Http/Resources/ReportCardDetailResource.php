<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportCardDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject' => [
                'id' => $this->subject->id,
                'name' => $this->subject->name,
                'code' => $this->subject->code ?? null,
            ],
            'component_type' => $this->component_type,
            'component_label' => $this->component_label,
            'score' => $this->score ? (float) number_format($this->score, 2) : null,
            'score_display' => $this->score_display,
            'predicate' => $this->predicate,
            'predicate_display' => $this->predicate_display,
            'description' => $this->description,
            'narrative' => $this->narrative,
            'passed' => $this->passed,
            'passed_label' => $this->passed_label,
            'full_display_name' => $this->full_display_name,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
