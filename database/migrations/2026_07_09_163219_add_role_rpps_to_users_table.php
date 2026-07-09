<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['patient', 'pro'])->default('patient')->after('password');
            $table->string('rpps')->nullable()->unique()->after('role'); // RPPS pro
            $table->boolean('rpps_verified')->default(false)->after('rpps');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'rpps', 'rpps_verified']);
        });
    }
};