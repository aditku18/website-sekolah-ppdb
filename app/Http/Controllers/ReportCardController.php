<?php

namespace App\Http\Controllers;

use App\Models\ReportCard;
use App\Http\Resources\ReportCardResource;
use Illuminate\Http\Request;

class ReportCardController extends Controller
{
    public function index(Request $request)
    {
        $query = ReportCard::with(['student', 'academicYear', 'classroom']);
        
        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }
        
        if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->classroom_id);
        }
        
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        
        return ReportCardResource::collection($query->paginate());
    }

    public function show(ReportCard $reportCard)
    {
        $reportCard->load(['reportCardDetails.subject']);
        return new ReportCardResource($reportCard);
    }

    public function store(Request $request)
    {
        // Implementation for creating report cards
    }

    public function update(Request $request, ReportCard $reportCard)
    {
        // Implementation for updating report cards
    }

    public function publish(ReportCard $reportCard)
    {
        $reportCard->update([
            'status' => 'published',
            'published_by' => auth()->id(),
            'published_at' => now(),
        ]);

        return new ReportCardResource($reportCard);
    }
}
