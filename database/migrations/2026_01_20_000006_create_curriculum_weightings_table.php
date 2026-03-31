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
        Schema::create('curriculum_weightings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_id')->constrained('curriculums')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('assessment_type_id')->constrained('assessment_types')->onDelete('cascade');
            $table->enum('grade_level', ['X', 'XI', 'XII', '1', '2', '3', '4', '5', '6']);
            $table->decimal('weight', 5, 2); // Bobot dalam persen
            $table->decimal('max_score', 5, 2)->default(100.00);
            $table->boolean('active')->default(true);
            $table->timestamps();
            
            $table->unique(['curriculum_id', 'subject_id', 'assessment_type_id', 'grade_level'], 'curriculum_weight_unique');
            $table->index(['curriculum_id', 'subject_id', 'grade_level']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curriculum_weightings');
    }
};
