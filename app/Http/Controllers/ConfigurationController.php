<?php

namespace App\Http\Controllers;

use App\Models\Curriculum;
use App\Models\CurriculumWeighting;
use App\Models\GradeConversion;
use App\Models\AssessmentType;
use App\Models\School;
use App\Models\AcademicYear;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ConfigurationController extends Controller
{
    public function index()
    {
        // Only admin can access
        if (!in_array(Auth::user()->role, ['admin_sekolah', 'admin_yayasan'])) {
            abort(403, 'Unauthorized');
        }

        return view('config.index');
    }

    // ==================== CURRICULUM CONFIGURATION ====================
    
    public function curriculumIndex()
    {
        if (!in_array(Auth::user()->role, ['admin_sekolah', 'admin_yayasan'])) {
            abort(403, 'Unauthorized');
        }

        $curriculums = Curriculum::withCount('curriculumSubjects')->get();
        
        return view('config.curriculum.index', compact('curriculums'));
    }
    
    public function curriculumWeightings($curriculumId)
    {
        if (!in_array(Auth::user()->role, ['admin_sekolah', 'admin_yayasan'])) {
            abort(403, 'Unauthorized');
        }

        $curriculum = Curriculum::findOrFail($curriculumId);
        $weightings = $curriculum->curriculumWeightings()
            ->with(['subject', 'assessmentType'])
            ->orderBy('subject_id')
            ->orderBy('assessment_type_id')
            ->get();

        return view('config.curriculum.weightings', compact('curriculum', 'weightings'));
    }
    
    public function storeCurriculumWeightings(Request $request, $curriculumId)
    {
        if (!in_array(Auth::user()->role, ['admin_sekolah', 'admin_yayasan'])) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'weightings' => 'required|array',
            'weightings.*.subject_id' => 'required|exists:subjects,id',
            'weightings.*.assessment_type_id' => 'required|exists:assessment_types,id',
            'weightings.*.grade_level' => 'required|in:X,XI,XII,1,2,3,4,5,6',
            'weightings.*.weight' => 'required|numeric|min:0|max:100',
            'weightings.*.max_score' => 'required|numeric|min:1|max:100',
        ]);

        $curriculum = Curriculum::findOrFail($curriculumId);

        try {
            foreach ($request->weightings as $weightingData) {
                CurriculumWeighting::updateOrCreate(
                    [
                        'curriculum_id' => $curriculumId,
                        'subject_id' => $weightingData['subject_id'],
                        'assessment_type_id' => $weightingData['assessment_type_id'],
                        'grade_level' => $weightingData['grade_level'],
                    ],
                    [
                        'weight' => $weightingData['weight'],
                        'max_score' => $weightingData['max_score'],
                        'active' => true,
                    ]
                );
            }

            return back()->with('success', 'Bobot penilaian berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    public function curriculumConversions($curriculumId)
    {
        if (!in_array(Auth::user()->role, ['admin_sekolah', 'admin_yayasan'])) {
            abort(403, 'Unauthorized');
        }

        $curriculum = Curriculum::findOrFail($curriculumId);
        $conversions = $curriculum->gradeConversions()
            ->orderBy('score_min', 'desc')
            ->get();

        return view('config.curriculum.conversions', compact('curriculum', 'conversions'));
    }
    
    public function storeCurriculumConversions(Request $request, $curriculumId)
    {
        if (!in_array(Auth::user()->role, ['admin_sekolah', 'admin_yayasan'])) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'conversions' => 'required|array',
            'conversions.*.score_min' => 'required|numeric|min:0|max:100',
            'conversions.*.score_max' => 'required|numeric|min:0|max:100',
            'conversions.*.predicate' => 'required|string|max:2',
            'conversions.*.description' => 'required|string|max:100',
            'conversions.*.passing_score' => 'required|numeric|min:0|max:100',
        ]);

        $curriculum = Curriculum::findOrFail($curriculumId);

        try {
            foreach ($request->conversions as $conversionData) {
                GradeConversion::updateOrCreate(
                    [
                        'curriculum_id' => $curriculumId,
                        'score_min' => $conversionData['score_min'],
                        'score_max' => $conversionData['score_max'],
                    ],
                    [
                        'predicate' => $conversionData['predicate'],
                        'description' => $conversionData['description'],
                        'passing_score' => $conversionData['passing_score'],
                        'active' => true,
                    ]
                );
            }

            return back()->with('success', 'Konversi nilai berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ==================== ASSESSMENT TYPES ====================
    
    public function assessmentTypes()
    {
        if (!in_array(Auth::user()->role, ['admin_sekolah', 'admin_yayasan'])) {
            abort(403, 'Unauthorized');
        }

        $assessmentTypes = AssessmentType::orderBy('category')->orderBy('name')->get();
        
        return view('config.assessment-types.index', compact('assessmentTypes'));
    }
    
    public function storeAssessmentType(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin_sekolah', 'admin_yayasan'])) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:50',
            'code' => 'required|string|max:20|unique:assessment_types,code',
            'category' => 'required|in:pengetahuan,keterampilan,sikap,projek',
            'is_formative' => 'required|boolean',
            'description' => 'nullable|string|max:500',
        ]);

        try {
            AssessmentType::create([
                'name' => $request->name,
                'code' => $request->code,
                'category' => $request->category,
                'is_formative' => $request->is_formative,
                'description' => $request->description,
                'active' => true,
            ]);

            return back()->with('success', 'Jenis penilaian berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    // ==================== SCHOOL & ACADEMIC YEAR ====================
    
    public function schools()
    {
        if (!in_array(Auth::user()->role, ['admin_sekolah', 'admin_yayasan'])) {
            abort(403, 'Unauthorized');
        }

        $schools = School::orderBy('level')->orderBy('name')->get();
        
        return view('config.schools.index', compact('schools'));
    }
    
    public function academicYears()
    {
        if (!in_array(Auth::user()->role, ['admin_sekolah', 'admin_yayasan'])) {
            abort(403, 'Unauthorized');
        }

        $academicYears = AcademicYear::orderBy('year', 'desc')->orderBy('semester', 'desc')->get();
        
        return view('config.academic-years.index', compact('academicYears'));
    }
    
    public function classrooms()
    {
        if (!in_array(Auth::user()->role, ['admin_sekolah', 'admin_yayasan'])) {
            abort(403, 'Unauthorized');
        }

        $classrooms = Classroom::with(['school', 'academicYear', 'homeroomTeacher'])
            ->orderBy('academic_year_id', 'desc')
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();
        
        return view('config.classrooms.index', compact('classrooms'));
    }
}
