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
        // Create missing core tables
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

        // Add foreign keys after tables are created
        Schema::table('classrooms', function (Blueprint $table) {
            $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
            $table->foreign('academic_year_id')->references('id')->on('academic_years')->onDelete('cascade');
            $table->foreign('homeroom_teacher_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classrooms');
        Schema::dropIfExists('academic_years');
        Schema::dropIfExists('curriculums');
    }
};
