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
        Schema::create('grade_locks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained('classrooms')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->enum('semester', [1, 2]);
            $table->enum('component_type', ['pengetahuan', 'keterampilan', 'sikap', 'projek'])->nullable();
            $table->boolean('locked')->default(false);
            $table->foreignId('locked_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('locked_at')->nullable();
            $table->text('reason')->nullable();
            $table->timestamps();
            
            $table->unique(['classroom_id', 'subject_id', 'academic_year_id', 'semester', 'component_type'], 'grade_lock_unique');
            $table->index(['classroom_id', 'locked']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_locks');
    }
};
