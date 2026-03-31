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
        Schema::table('subjects', function (Blueprint $table) {
            $table->string('code', 20)->unique()->after('name');
            $table->enum('category', ['umum', 'keagamaan', 'keterampilan', 'olahraga'])->default('umum')->after('code');
            $table->text('description')->nullable()->after('category');
            $table->boolean('active')->default(true)->after('description');
            
            $table->index(['category', 'active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropColumn(['code', 'category', 'description', 'active']);
        });
    }
};
