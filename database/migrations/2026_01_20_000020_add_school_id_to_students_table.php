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
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->constrained('schools')->onDelete('set null')->after('id');
            $table->date('birth_date')->nullable()->after('address');
            $table->enum('gender_new', ['L', 'P'])->nullable()->after('birth_date');
            $table->string('religion', 20)->nullable()->after('gender_new');
            $table->string('parent_name', 100)->nullable()->after('religion');
            $table->string('parent_phone', 20)->nullable()->after('parent_name');
            $table->enum('status', ['active', 'graduated', 'transferred', 'dropout'])->default('active')->after('parent_phone');
            
            $table->index(['school_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['school_id', 'birth_date', 'gender_new', 'religion', 'parent_name', 'parent_phone', 'status']);
        });
    }
};
