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
        Schema::create('report_card_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_card_id')->constrained('report_cards')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->enum('component_type', ['pengetahuan', 'keterampilan', 'sikap', 'projek']);
            $table->decimal('score', 5, 2)->nullable();
            $table->string('predicate', 2)->nullable();
            $table->text('description')->nullable();
            $table->text('narrative')->nullable(); // Deskripsi naratif guru
            $table->boolean('passed')->nullable();
            $table->timestamps();
            
            $table->unique(['report_card_id', 'subject_id', 'component_type'], 'report_card_detail_unique');
            $table->index(['report_card_id', 'component_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_card_details');
    }
};
