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
        Schema::create('curriculum_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_id')->constrained('curriculums')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->enum('grade_level', ['X', 'XI', 'XII', '1', '2', '3', '4', '5', '6']);
            $table->tinyInteger('hours_per_week')->default(2);
            $table->decimal('kkm', 5, 2)->default(75.00);
            $table->boolean('active')->default(true);
            $table->timestamps();
            
            $table->unique(['curriculum_id', 'subject_id', 'grade_level']);
            $table->index(['curriculum_id', 'grade_level']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curriculum_subjects');
    }
};
