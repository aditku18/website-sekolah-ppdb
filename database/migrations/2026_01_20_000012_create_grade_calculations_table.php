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
        Schema::create('grade_calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->foreignId('curriculum_id')->constrained('curriculums')->onDelete('cascade');
            $table->enum('component_type', ['pengetahuan', 'keterampilan', 'sikap', 'projek']);
            $table->decimal('raw_score', 5, 2)->nullable(); // Rata-rata nilai mentah
            $table->decimal('weighted_score', 5, 2)->nullable(); // Nilai setelah bobot
            $table->decimal('final_score', 5, 2)->nullable(); // Nilai akhir per komponen
            $table->string('predicate', 2)->nullable(); // A, B, C, D
            $table->text('description')->nullable(); // Deskripsi predikat
            $table->boolean('passed')->nullable();
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();
            
            $table->unique(['student_id', 'subject_id', 'academic_year_id', 'component_type'], 'grade_calc_unique');
            $table->index(['student_id', 'academic_year_id']);
            $table->index(['subject_id', 'academic_year_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_calculations');
    }
};
