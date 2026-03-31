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
        // Create tables if they don't exist - without foreign keys first
        if (!Schema::hasTable('classrooms')) {
            Schema::create('classrooms', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id');
                $table->unsignedBigInteger('academic_year_id');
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

        // Add foreign keys after tables are created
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
                
                $table->index(['classroom_id', 'subject_id', 'academic_year_id']);
                $table->index(['scheduled_date']);
            });
        }

        Schema::table('assessment_schedules', function (Blueprint $table) {
            $table->foreign('classroom_id')->references('id')->on('classrooms')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('assessment_type_id')->references('id')->on('assessment_types')->onDelete('cascade');
            $table->foreign('academic_year_id')->references('id')->on('academic_years')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });

        if (!Schema::hasTable('grade_entries')) {
            Schema::create('grade_entries', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id');
                $table->unsignedBigInteger('assessment_schedule_id');
                $table->decimal('score', 5, 2);
                $table->text('notes')->nullable();
                $table->enum('status', ['draft', 'submitted', 'approved', 'locked'])->default('draft');
                $table->unsignedBigInteger('submitted_by')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();
                
                $table->unique(['student_id', 'assessment_schedule_id'], 'grade_entry_unique');
                $table->index(['assessment_schedule_id', 'status']);
                $table->index(['student_id', 'status']);
            });
        }

        Schema::table('grade_entries', function (Blueprint $table) {
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('assessment_schedule_id')->references('id')->on('assessment_schedules')->onDelete('cascade');
            $table->foreign('submitted_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
        });

        if (!Schema::hasTable('grade_calculations')) {
            Schema::create('grade_calculations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id');
                $table->unsignedBigInteger('subject_id');
                $table->unsignedBigInteger('academic_year_id');
                $table->unsignedBigInteger('curriculum_id');
                $table->enum('component_type', ['pengetahuan', 'keterampilan', 'sikap', 'projek']);
                $table->decimal('raw_score', 5, 2)->nullable();
                $table->decimal('weighted_score', 5, 2)->nullable();
                $table->decimal('final_score', 5, 2)->nullable();
                $table->string('predicate', 2)->nullable();
                $table->text('description')->nullable();
                $table->boolean('passed')->nullable();
                $table->timestamp('calculated_at')->nullable();
                $table->timestamps();
                
                $table->unique(['student_id', 'subject_id', 'academic_year_id', 'component_type'], 'grade_calc_unique');
                $table->index(['student_id', 'academic_year_id']);
                $table->index(['subject_id', 'academic_year_id']);
            });
        }

        Schema::table('grade_calculations', function (Blueprint $table) {
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('academic_year_id')->references('id')->on('academic_years')->onDelete('cascade');
            $table->foreign('curriculum_id')->references('id')->on('curriculums')->onDelete('cascade');
        });

        if (!Schema::hasTable('grade_conversions')) {
            Schema::create('grade_conversions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('curriculum_id');
                $table->decimal('score_min', 5, 2);
                $table->decimal('score_max', 5, 2);
                $table->string('predicate', 2);
                $table->string('description', 100);
                $table->decimal('passing_score', 5, 2)->default(70.00);
                $table->boolean('active')->default(true);
                $table->timestamps();
                
                $table->unique(['curriculum_id', 'score_min', 'score_max'], 'grade_conversion_unique');
                $table->index(['curriculum_id', 'predicate']);
            });
        }

        Schema::table('grade_conversions', function (Blueprint $table) {
            $table->foreign('curriculum_id')->references('id')->on('curriculums')->onDelete('cascade');
        });

        if (!Schema::hasTable('report_cards')) {
            Schema::create('report_cards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('student_id');
                $table->unsignedBigInteger('academic_year_id');
                $table->unsignedBigInteger('classroom_id');
                $table->enum('semester', [1, 2]);
                $table->decimal('final_average', 5, 2)->nullable();
                $table->string('final_predicate', 2)->nullable();
                $table->enum('status', ['draft', 'published', 'locked'])->default('draft');
                $table->unsignedBigInteger('generated_by')->nullable();
                $table->timestamp('generated_at')->nullable();
                $table->unsignedBigInteger('published_by')->nullable();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
                
                $table->unique(['student_id', 'academic_year_id', 'semester'], 'report_card_unique');
                $table->index(['classroom_id', 'semester', 'status']);
            });
        }

        Schema::table('report_cards', function (Blueprint $table) {
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('academic_year_id')->references('id')->on('academic_years')->onDelete('cascade');
            $table->foreign('classroom_id')->references('id')->on('classrooms')->onDelete('cascade');
            $table->foreign('generated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('published_by')->references('id')->on('users')->onDelete('set null');
        });

        if (!Schema::hasTable('report_card_details')) {
            Schema::create('report_card_details', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('report_card_id');
                $table->unsignedBigInteger('subject_id');
                $table->enum('component_type', ['pengetahuan', 'keterampilan', 'sikap', 'projek']);
                $table->decimal('score', 5, 2)->nullable();
                $table->string('predicate', 2)->nullable();
                $table->text('description')->nullable();
                $table->text('narrative')->nullable();
                $table->boolean('passed')->nullable();
                $table->timestamps();
                
                $table->unique(['report_card_id', 'subject_id', 'component_type'], 'report_card_detail_unique');
                $table->index(['report_card_id', 'component_type']);
            });
        }

        Schema::table('report_card_details', function (Blueprint $table) {
            $table->foreign('report_card_id')->references('id')->on('report_cards')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
        });

        if (!Schema::hasTable('grade_histories')) {
            Schema::create('grade_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('grade_entry_id');
                $table->decimal('old_score', 5, 2);
                $table->decimal('new_score', 5, 2);
                $table->unsignedBigInteger('changed_by');
                $table->string('ip_address', 45)->nullable();
                $table->text('reason')->nullable();
                $table->timestamps();
                
                $table->index(['grade_entry_id', 'changed_by']);
                $table->index(['changed_at']);
            });
        }

        Schema::table('grade_histories', function (Blueprint $table) {
            $table->foreign('grade_entry_id')->references('id')->on('grade_entries')->onDelete('cascade');
            $table->foreign('changed_by')->references('id')->on('users')->onDelete('cascade');
        });

        if (!Schema::hasTable('grade_approvals')) {
            Schema::create('grade_approvals', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('grade_entry_id');
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                
                $table->unique(['grade_entry_id'], 'grade_approval_unique');
                $table->index(['status', 'approved_by']);
            });
        }

        Schema::table('grade_approvals', function (Blueprint $table) {
            $table->foreign('grade_entry_id')->references('id')->on('grade_entries')->onDelete('cascade');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
        });

        if (!Schema::hasTable('grade_locks')) {
            Schema::create('grade_locks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('classroom_id');
                $table->unsignedBigInteger('subject_id');
                $table->unsignedBigInteger('academic_year_id');
                $table->enum('semester', [1, 2]);
                $table->enum('component_type', ['pengetahuan', 'keterampilan', 'sikap', 'projek'])->nullable();
                $table->boolean('locked')->default(false);
                $table->unsignedBigInteger('locked_by')->nullable();
                $table->timestamp('locked_at')->nullable();
                $table->text('reason')->nullable();
                $table->timestamps();
                
                $table->unique(['classroom_id', 'subject_id', 'academic_year_id', 'semester', 'component_type'], 'grade_lock_unique');
                $table->index(['classroom_id', 'locked']);
            });
        }

        Schema::table('grade_locks', function (Blueprint $table) {
            $table->foreign('classroom_id')->references('id')->on('classrooms')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('academic_year_id')->references('id')->on('academic_years')->onDelete('cascade');
            $table->foreign('locked_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop tables in reverse order of creation
        Schema::dropIfExists('grade_locks');
        Schema::dropIfExists('grade_approvals');
        Schema::dropIfExists('grade_histories');
        Schema::dropIfExists('report_card_details');
        Schema::dropIfExists('report_cards');
        Schema::dropIfExists('grade_conversions');
        Schema::dropIfExists('grade_calculations');
        Schema::dropIfExists('grade_entries');
        Schema::dropIfExists('assessment_schedules');
        Schema::dropIfExists('teacher_assignments');
    }
};
