<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop existing foreign keys that are causing issues
        Schema::table('classrooms', function (Blueprint $table) {
            $table->dropForeign(['classrooms_school_id_foreign']);
            $table->dropForeign(['classrooms_academic_year_id_foreign']);
            $table->dropForeign(['classrooms_homeroom_teacher_id_foreign']);
        });

        Schema::table('teacher_assignments', function (Blueprint $table) {
            $table->dropForeign(['teacher_assignments_teacher_id_foreign']);
            $table->dropForeign(['teacher_assignments_classroom_id_foreign']);
            $table->dropForeign(['teacher_assignments_subject_id_foreign']);
            $table->dropForeign(['teacher_assignments_academic_year_id_foreign']);
        });

        Schema::table('assessment_schedules', function (Blueprint $table) {
            $table->dropForeign(['assessment_schedules_classroom_id_foreign']);
            $table->dropForeign(['assessment_schedules_subject_id_foreign']);
            $table->dropForeign(['assessment_schedules_assessment_type_id_foreign']);
            $table->dropForeign(['assessment_schedules_academic_year_id_foreign']);
            $table->dropForeign(['assessment_schedules_created_by_foreign']);
        });

        // Re-add foreign keys properly
        Schema::table('classrooms', function (Blueprint $table) {
            $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
            $table->foreign('academic_year_id')->references('id')->on('academic_years')->onDelete('cascade');
            $table->foreign('homeroom_teacher_id')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('teacher_assignments', function (Blueprint $table) {
            $table->foreign('teacher_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('classroom_id')->references('id')->on('classrooms')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('academic_year_id')->references('id')->on('academic_years')->onDelete('cascade');
        });

        Schema::table('assessment_schedules', function (Blueprint $table) {
            $table->foreign('classroom_id')->references('id')->on('classrooms')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('assessment_type_id')->references('id')->on('assessment_types')->onDelete('cascade');
            $table->foreign('academic_year_id')->references('id')->on('academic_years')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign keys again
        Schema::table('classrooms', function (Blueprint $table) {
            $table->dropForeign(['classrooms_school_id_foreign']);
            $table->dropForeign(['classrooms_academic_year_id_foreign']);
            $table->dropForeign(['classrooms_homeroom_teacher_id_foreign']);
        });

        Schema::table('teacher_assignments', function (Blueprint $table) {
            $table->dropForeign(['teacher_assignments_teacher_id_foreign']);
            $table->dropForeign(['teacher_assignments_classroom_id_foreign']);
            $table->dropForeign(['teacher_assignments_subject_id_foreign']);
            $table->dropForeign(['teacher_assignments_academic_year_id_foreign']);
        });

        Schema::table('assessment_schedules', function (Blueprint $table) {
            $table->dropForeign(['assessment_schedules_classroom_id_foreign']);
            $table->dropForeign(['assessment_schedules_subject_id_foreign']);
            $table->dropForeign(['assessment_schedules_assessment_type_id_foreign']);
            $table->dropForeign(['assessment_schedules_academic_year_id_foreign']);
            $table->dropForeign(['assessment_schedules_created_by_foreign']);
        });
    }
};
