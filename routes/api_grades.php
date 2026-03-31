<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GradeEntryController;
use App\Http\Controllers\ReportCardController;
use App\Http\Controllers\AnalyticsController;

/*
|--------------------------------------------------------------------------
| API Routes - Grade Management
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    
    // Grade Entry Routes
    Route::prefix('grades')->group(function () {
        Route::get('/', [GradeEntryController::class, 'index'])->name('grades.entries.index');
        Route::post('/', [GradeEntryController::class, 'store'])->name('grades.entries.store');
        Route::get('/{gradeEntry}', [GradeEntryController::class, 'show'])->name('grades.entries.show');
        Route::put('/{gradeEntry}', [GradeEntryController::class, 'update'])->name('grades.entries.update');
        Route::delete('/{gradeEntry}', [GradeEntryController::class, 'destroy'])->name('grades.entries.destroy');
        
        // Actions
        Route::post('/{gradeEntry}/submit', [GradeEntryController::class, 'submit'])->name('grades.entries.submit');
        Route::post('/{gradeEntry}/approve', [GradeEntryController::class, 'approve'])->name('grades.entries.approve');
        Route::post('/{gradeEntry}/reject', [GradeEntryController::class, 'reject'])->name('grades.entries.reject');
        Route::post('/{gradeEntry}/lock', [GradeEntryController::class, 'lock'])->name('grades.entries.lock');
        
        // Import/Export
        Route::post('/import/{scheduleId}', [GradeEntryController::class, 'import'])->name('grades.entries.import');
        Route::get('/export/template/{scheduleId}', [GradeEntryController::class, 'exportTemplate'])->name('grades.entries.export.template');
    });
    
    // Assessment Schedule Routes
    Route::prefix('assessment-schedules')->group(function () {
        Route::get('/', [AssessmentScheduleController::class, 'index'])->name('assessment.schedules.index');
        Route::post('/', [AssessmentScheduleController::class, 'store'])->name('assessment.schedules.store');
        Route::get('/{assessmentSchedule}', [AssessmentScheduleController::class, 'show'])->name('assessment.schedules.show');
        Route::put('/{assessmentSchedule}', [AssessmentScheduleController::class, 'update'])->name('assessment.schedules.update');
        Route::delete('/{assessmentSchedule}', [AssessmentScheduleController::class, 'destroy'])->name('assessment.schedules.destroy');
        
        // Get schedules by classroom and subject
        Route::get('/classroom/{classroomId}/subject/{subjectId}', [AssessmentScheduleController::class, 'getByClassroomAndSubject'])
            ->name('assessment.schedules.by.classroom.subject');
    });
    
    // Report Card Routes
    Route::prefix('report-cards')->group(function () {
        Route::get('/', [ReportCardController::class, 'index'])->name('report.cards.index');
        Route::post('/', [ReportCardController::class, 'store'])->name('report.cards.store');
        Route::get('/{reportCard}', [ReportCardController::class, 'show'])->name('report.cards.show');
        Route::put('/{reportCard}', [ReportCardController::class, 'update'])->name('report.cards.update');
        Route::delete('/{reportCard}', [ReportCardController::class, 'destroy'])->name('report.cards.destroy');
        
        // Actions
        Route::post('/{reportCard}/publish', [ReportCardController::class, 'publish'])->name('report.cards.publish');
        Route::post('/{reportCard}/lock', [ReportCardController::class, 'lock'])->name('report.cards.lock');
        Route::post('/{reportCard}/unlock', [ReportCardController::class, 'unlock'])->name('report.cards.unlock');
        
        // Export
        Route::get('/{reportCard}/export/pdf', [ReportCardController::class, 'exportPdf'])->name('report.cards.export.pdf');
        Route::get('/{reportCard}/export/excel', [ReportCardController::class, 'exportExcel'])->name('report.cards.export.excel');
        
        // Bulk operations
        Route::post('/bulk/generate', [ReportCardController::class, 'bulkGenerate'])->name('report.cards.bulk.generate');
        Route::post('/bulk/publish', [ReportCardController::class, 'bulkPublish'])->name('report.cards.bulk.publish');
    });
    
    // Analytics Routes
    Route::prefix('analytics')->group(function () {
        // Class analytics
        Route::get('/class/{classroomId}', [AnalyticsController::class, 'classAnalytics'])->name('analytics.class');
        Route::get('/class/{classroomId}/subject/{subjectId}', [AnalyticsController::class, 'classSubjectAnalytics'])
            ->name('analytics.class.subject');
        
        // Student analytics
        Route::get('/student/{studentId}', [AnalyticsController::class, 'studentAnalytics'])->name('analytics.student');
        Route::get('/student/{studentId}/progress', [AnalyticsController::class, 'studentProgress'])
            ->name('analytics.student.progress');
        
        // Subject analytics
        Route::get('/subject/{subjectId}', [AnalyticsController::class, 'subjectAnalytics'])->name('analytics.subject');
        
        // Grade distribution
        Route::get('/distribution/class/{classroomId}', [AnalyticsController::class, 'classGradeDistribution'])
            ->name('analytics.distribution.class');
        Route::get('/distribution/subject/{subjectId}', [AnalyticsController::class, 'subjectGradeDistribution'])
            ->name('analytics.distribution.subject');
        
        // KKM achievement
        Route::get('/kkm/class/{classroomId}', [AnalyticsController::class, 'classKkmAchievement'])
            ->name('analytics.kkm.class');
        Route::get('/kkm/subject/{subjectId}', [AnalyticsController::class, 'subjectKkmAchievement'])
            ->name('analytics.kkm.subject');
        
        // Ranking
        Route::get('/ranking/class/{classroomId}', [AnalyticsController::class, 'classRanking'])->name('analytics.ranking.class');
        Route::get('/ranking/subject/{subjectId}', [AnalyticsController::class, 'subjectRanking'])->name('analytics.ranking.subject');
    });
    
    // Configuration Routes
    Route::prefix('config')->group(function () {
        // Curriculum weightings
        Route::get('/curriculum/{curriculumId}/weightings', [ConfigurationController::class, 'getCurriculumWeightings'])
            ->name('config.curriculum.weightings');
        Route::post('/curriculum/{curriculumId}/weightings', [ConfigurationController::class, 'storeCurriculumWeightings'])
            ->name('config.curriculum.weightings.store');
        
        // Grade conversions
        Route::get('/curriculum/{curriculumId}/conversions', [ConfigurationController::class, 'getGradeConversions'])
            ->name('config.curriculum.conversions');
        Route::post('/curriculum/{curriculumId}/conversions', [ConfigurationController::class, 'storeGradeConversions'])
            ->name('config.curriculum.conversions.store');
        
        // Assessment types
        Route::get('/assessment-types', [ConfigurationController::class, 'getAssessmentTypes'])
            ->name('config.assessment.types');
    });
});

// Public routes for AI integration (with API key authentication)
Route::middleware('api.key')->prefix('ai')->group(function () {
    Route::get('/predictions/{studentId}', [AIController::class, 'predictions'])->name('ai.predictions');
    Route::get('/recommendations/{classroomId}', [AIController::class, 'recommendations'])->name('ai.recommendations');
    Route::post('/grade-analysis', [AIController::class, 'analyzeGrades'])->name('ai.grade.analysis');
});
