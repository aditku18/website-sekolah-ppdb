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
        Schema::create('grade_conversions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_id')->constrained('curriculums')->onDelete('cascade');
            $table->decimal('score_min', 5, 2);
            $table->decimal('score_max', 5, 2);
            $table->string('predicate', 2); // A, B, C, D
            $table->string('description', 100); // Sangat Baik, Baik, dll
            $table->decimal('passing_score', 5, 2)->default(70.00);
            $table->boolean('active')->default(true);
            $table->timestamps();
            
            $table->unique(['curriculum_id', 'score_min', 'score_max'], 'grade_conversion_unique');
            $table->index(['curriculum_id', 'predicate']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_conversions');
    }
};
