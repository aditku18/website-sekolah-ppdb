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
        // Create curriculums table
        if (!Schema::hasTable('curriculums')) {
            Schema::create('curriculums', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('code', 20)->unique();
                $table->text('description')->nullable();
                $table->boolean('active')->default(true);
                $table->timestamps();
                
                $table->index(['active']);
            });
        }

        // Create academic_years table
        if (!Schema::hasTable('academic_years')) {
            Schema::create('academic_years', function (Blueprint $table) {
                $table->id();
                $table->string('year', 9); // Format: 2024/2025
                $table->enum('semester', [1, 2]);
                $table->date('start_date');
                $table->date('end_date');
                $table->boolean('active')->default(false);
                $table->text('description')->nullable();
                $table->timestamps();
                
                $table->unique(['year', 'semester']);
                $table->index(['active']);
            });
        }

        // Create schools table if not exists
        if (!Schema::hasTable('schools')) {
            Schema::create('schools', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->enum('level', ['TK', 'SD', 'SMP', 'SMA', 'SMK']);
                $table->text('address')->nullable();
                $table->string('phone', 20)->nullable();
                $table->string('email', 100)->nullable();
                $table->string('principal_name', 100)->nullable();
                $table->boolean('active')->default(true);
                $table->timestamps();
                
                $table->index(['level', 'active']);
            });
        }

        // Create classrooms table if not exists
        if (!Schema::hasTable('classrooms')) {
            Schema::create('classrooms', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->nullable();
                $table->unsignedBigInteger('academic_year_id')->nullable();
                $table->string('name', 50);
                $table->enum('grade_level', ['X', 'XI', 'XII', '1', '2', '3', '4', '5', '6']);
                $table->unsignedBigInteger('homeroom_teacher_id')->nullable();
                $table->integer('capacity')->default(36);
                $table->boolean('active')->default(true);
                $table->timestamps();
                
                $table->unique(['school_id', 'academic_year_id', 'name']);
                $table->index(['school_id', 'grade_level']);
            });
        }

        // Create teacher_assignments table if not exists
        if (!Schema::hasTable('teacher_assignments')) {
            Schema::create('teacher_assignments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('teacher_id');
                $table->unsignedBigInteger('classroom_id');
                $table->unsignedBigInteger('subject_id');
                $table->unsignedBigInteger('academic_year_id');
                $table->boolean('is_homeroom')->default(false);
                $table->boolean('active')->default(true);
                $table->timestamps();
                
                $table->unique(['teacher_id', 'classroom_id', 'subject_id', 'academic_year_id'], 'teacher_assignment_unique');
                $table->index(['teacher_id', 'academic_year_id']);
                $table->index(['classroom_id', 'subject_id']);
            });
        }

        // Create assessment_schedules table if not exists
        if (!Schema::hasTable('assessment_schedules')) {
            Schema::create('assessment_schedules', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('classroom_id');
                $table->unsignedBigInteger('subject_id');
                $table->unsignedBigInteger('assessment_type_id');
                $table->unsignedBigInteger('academic_year_id');
                $table->string('title', 150);
                $table->text('description')->nullable();
                $table->date('scheduled_date');
                $table->decimal('max_score', 5, 2)->default(100.00);
                $table->enum('status', ['scheduled', 'ongoing', 'completed', 'cancelled'])->default('scheduled');
                $table->unsignedBigInteger('created_by');
                $table->timestamps();
                
                $table->index(['classroom_id', 'subject_id', 'academic_year_id'], 'assessment_schedule_index');
                $table->index(['scheduled_date'], 'assessment_date_index');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_schedules');
        Schema::dropIfExists('teacher_assignments');
        Schema::dropIfExists('classrooms');
        Schema::dropIfExists('schools');
        Schema::dropIfExists('academic_years');
        Schema::dropIfExists('curriculums');
    }
};
