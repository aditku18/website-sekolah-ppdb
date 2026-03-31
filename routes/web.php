<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\GradeEntryController;
use App\Http\Controllers\ReportCardController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ConfigurationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Legacy Student Routes
    Route::resource('students', StudentController::class);
    Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
    
    // Legacy Grade Routes (for backward compatibility)
    Route::resource('grades', GradeController::class);
    Route::post('grades/import', [GradeController::class, 'import'])->name('grades.import');
    Route::get('grades/export', [GradeController::class, 'export'])->name('grades.export');
    Route::get('grades-by-class/input', [GradeController::class, 'inputByClass'])->name('grades.input-by-class');
    Route::get('grades-by-class/students/{class}', [GradeController::class, 'getStudentsByClass'])->name('grades.get-students-by-class');
    Route::post('grades-by-class/store', [GradeController::class, 'storeByClass'])->name('grades.store-by-class');
    
    // Attendance Routes
    Route::resource('attendances', AttendanceController::class);
    Route::get('attendances/bulk-create', [AttendanceController::class, 'bulkCreate'])->name('attendances.bulk-create');
    Route::get('attendances/students/{class}', [AttendanceController::class, 'getStudentsByClass'])->name('attendances.get-students-by-class');
    Route::get('attendances/report', [AttendanceController::class, 'report'])->name('attendances.report');
    
    // ==================== NEW ASSESSMENT SYSTEM ROUTES ====================
    
    // Grade Entry Management
    Route::prefix('assessment')->name('assessment.')->group(function () {
        Route::get('/schedules', [GradeEntryController::class, 'schedulesIndex'])->name('schedules.index');
        Route::get('/schedules/create', [GradeEntryController::class, 'scheduleCreate'])->name('schedules.create');
        Route::post('/schedules', [GradeEntryController::class, 'scheduleStore'])->name('schedules.store');
        Route::get('/schedules/{schedule}/edit', [GradeEntryController::class, 'scheduleEdit'])->name('schedules.edit');
        Route::put('/schedules/{schedule}', [GradeEntryController::class, 'scheduleUpdate'])->name('schedules.update');
        Route::delete('/schedules/{schedule}', [GradeEntryController::class, 'scheduleDestroy'])->name('schedules.destroy');
        
        // Grade Entry Routes
        Route::get('/entries', [GradeEntryController::class, 'index'])->name('entries.index');
        Route::get('/entries/{schedule}/create', [GradeEntryController::class, 'create'])->name('entries.create');
        Route::post('/entries/{schedule}', [GradeEntryController::class, 'store'])->name('entries.store');
        Route::get('/entries/{schedule}/edit', [GradeEntryController::class, 'edit'])->name('entries.edit');
        Route::put('/entries/{schedule}', [GradeEntryController::class, 'update'])->name('entries.update');
        Route::post('/entries/{schedule}/submit', [GradeEntryController::class, 'submit'])->name('entries.submit');
        
        // Import/Export
        Route::get('/entries/{schedule}/import', [GradeEntryController::class, 'importForm'])->name('entries.import.form');
        Route::post('/entries/{schedule}/import', [GradeEntryController::class, 'import'])->name('entries.import');
        Route::get('/entries/{schedule}/export/template', [GradeEntryController::class, 'exportTemplate'])->name('entries.export.template');
    });
    
    // Report Card Management
    Route::prefix('report-cards')->name('report-cards.')->group(function () {
        Route::get('/', [ReportCardController::class, 'index'])->name('index');
        Route::get('/create', [ReportCardController::class, 'create'])->name('create');
        Route::post('/', [ReportCardController::class, 'store'])->name('store');
        Route::get('/{reportCard}', [ReportCardController::class, 'show'])->name('show');
        Route::get('/{reportCard}/edit', [ReportCardController::class, 'edit'])->name('edit');
        Route::put('/{reportCard}', [ReportCardController::class, 'update'])->name('update');
        Route::post('/{reportCard}/publish', [ReportCardController::class, 'publish'])->name('publish');
        Route::post('/{reportCard}/lock', [ReportCardController::class, 'lock'])->name('lock');
        Route::get('/{reportCard}/export/pdf', [ReportCardController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/{reportCard}/export/excel', [ReportCardController::class, 'exportExcel'])->name('export.excel');
        
        // Bulk Operations
        Route::get('/bulk/generate', [ReportCardController::class, 'bulkGenerateForm'])->name('bulk.generate.form');
        Route::post('/bulk/generate', [ReportCardController::class, 'bulkGenerate'])->name('bulk.generate');
        Route::post('/bulk/publish', [ReportCardController::class, 'bulkPublish'])->name('bulk.publish');
    });
    
    // Analytics Dashboard
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/', [AnalyticsController::class, 'dashboard'])->name('dashboard');
        Route::get('/class/{classroomId}', [AnalyticsController::class, 'classAnalytics'])->name('class');
        Route::get('/student/{studentId}', [AnalyticsController::class, 'studentAnalytics'])->name('student');
        Route::get('/subject/{subjectId}', [AnalyticsController::class, 'subjectAnalytics'])->name('subject');
        Route::get('/ranking', [AnalyticsController::class, 'ranking'])->name('ranking');
        Route::get('/distribution', [AnalyticsController::class, 'distribution'])->name('distribution');
    });
    
    // Configuration Management
    Route::prefix('config')->name('config.')->group(function () {
        Route::get('/', [ConfigurationController::class, 'index'])->name('index');
        
        // Curriculum Configuration
        Route::get('/curriculum', [ConfigurationController::class, 'curriculumIndex'])->name('curriculum.index');
        Route::get('/curriculum/{curriculum}/weightings', [ConfigurationController::class, 'curriculumWeightings'])->name('curriculum.weightings');
        Route::post('/curriculum/{curriculum}/weightings', [ConfigurationController::class, 'storeCurriculumWeightings'])->name('curriculum.weightings.store');
        Route::get('/curriculum/{curriculum}/conversions', [ConfigurationController::class, 'curriculumConversions'])->name('curriculum.conversions');
        Route::post('/curriculum/{curriculum}/conversions', [ConfigurationController::class, 'storeCurriculumConversions'])->name('curriculum.conversions.store');
        
        // Assessment Types
        Route::get('/assessment-types', [ConfigurationController::class, 'assessmentTypes'])->name('assessment.types');
        Route::post('/assessment-types', [ConfigurationController::class, 'storeAssessmentType'])->name('assessment.types.store');
        
        // School & Academic Year
        Route::get('/schools', [ConfigurationController::class, 'schools'])->name('schools');
        Route::get('/academic-years', [ConfigurationController::class, 'academicYears'])->name('academic.years');
        Route::get('/classrooms', [ConfigurationController::class, 'classrooms'])->name('classrooms');
    });
    
    // Approval Management
    Route::prefix('approvals')->name('approvals.')->group(function () {
        Route::get('/grades', [GradeEntryController::class, 'approvalsIndex'])->name('grades.index');
        Route::post('/grades/{gradeEntry}/approve', [GradeEntryController::class, 'approve'])->name('grades.approve');
        Route::post('/grades/{gradeEntry}/reject', [GradeEntryController::class, 'reject'])->name('grades.reject');
    });
});

require __DIR__.'/auth.php';
