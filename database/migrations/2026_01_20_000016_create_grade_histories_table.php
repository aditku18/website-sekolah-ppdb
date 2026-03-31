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
        Schema::create('grade_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grade_entry_id')->constrained('grade_entries')->onDelete('cascade');
            $table->decimal('old_score', 5, 2);
            $table->decimal('new_score', 5, 2);
            $table->foreignId('changed_by')->constrained('users')->onDelete('cascade');
            $table->string('ip_address', 45)->nullable();
            $table->text('reason')->nullable();
            $table->timestamps();
            
            $table->index(['grade_entry_id', 'changed_by'], 'grade_hist_entry_user_idx');
            $table->index(['created_at'], 'grade_hist_created_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_histories');
    }
};
