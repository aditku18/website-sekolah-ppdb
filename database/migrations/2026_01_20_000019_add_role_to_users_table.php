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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 50)->default('siswa')->after('email');
            $table->string('phone', 20)->nullable()->after('role');
            $table->text('address')->nullable()->after('phone');
            $table->string('nip', 20)->nullable()->after('address');
            $table->string('nuptk', 20)->nullable()->after('nip');
            $table->boolean('active')->default(true)->after('nuptk');
            $table->string('avatar')->nullable()->after('active');
            
            $table->index(['role', 'active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'address', 'nip', 'nuptk', 'active', 'avatar']);
        });
    }
};
